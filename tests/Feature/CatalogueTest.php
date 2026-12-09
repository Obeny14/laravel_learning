<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_requires_sign_in(): void
    {
        $this->get('/produits')->assertRedirect('/connexion');
        $this->post('/categories', ['name' => 'Bureau'])->assertRedirect('/connexion');

        $this->assertDatabaseEmpty('categories');
    }

    public function test_dashboard_links_to_the_catalogue_after_sign_in(): void
    {
        $user = User::factory()->create();

        $this->post('/connexion', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertSee('/produits', false);
    }

    public function test_sign_in_resumes_the_requested_page(): void
    {
        $user = User::factory()->create();

        $this->get('/categories')->assertRedirect('/connexion');
        $this->post('/connexion', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/categories');
    }

    public function test_demo_seed_can_be_run_twice_without_duplicating_the_catalogue(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('products', 7);

        $this->post('/connexion', ['email' => 'test@example.com', 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->get('/produits')->assertOk()->assertSee('Lampe de bureau');
    }

    public function test_product_creation_explains_how_to_start_with_an_empty_catalogue(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/produits/creer')->assertOk()
            ->assertSee('Une catégorie est nécessaire')
            ->assertSee('/categories/creer', false);
    }

    public function test_category_can_be_created_and_read_with_a_generated_slug(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/categories/creer')->assertOk()->assertSee('Nouvelle catégorie');

        $response = $this->post('/categories', [
            'name' => 'Éclairage de bureau',
            'description' => 'Lampes et accessoires',
            'is_active' => '1',
        ]);

        $category = Category::query()->sole();
        $this->assertSame('eclairage-de-bureau', $category->slug);
        $this->assertTrue($category->is_active);

        $response->assertRedirect("/categories/{$category->id}")->assertSessionHas('success');

        $this->get("/categories/{$category->id}")->assertOk()
            ->assertSee('Éclairage de bureau')
            ->assertSee('Lampes et accessoires')
            ->assertSee('Catégorie créée.');

        $this->get('/categories')->assertOk()
            ->assertSee('Éclairage de bureau')
            ->assertDontSee('Catégorie créée.');
    }

    public function test_category_edit_shows_saved_values_and_can_keep_its_slug(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Papeterie', 'papeterie');

        $this->get("/categories/{$category->id}/modifier")->assertOk()
            ->assertSee('value="Papeterie"', false)
            ->assertSee('value="papeterie"', false)
            ->assertSee('checked', false);

        $this->put("/categories/{$category->id}", [
            'name' => 'Papeterie et fournitures',
            'slug' => 'papeterie',
            'is_active' => '0',
        ])->assertRedirect("/categories/{$category->id}")->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Papeterie et fournitures',
            'slug' => 'papeterie',
            'is_active' => false,
        ]);
    }

    public function test_category_with_a_duplicate_slug_keeps_the_entered_values(): void
    {
        $this->actingAs(User::factory()->create());
        $this->createCategory('Papeterie', 'papeterie');
        $category = $this->createCategory('Éclairage', 'eclairage');
        $editUrl = "/categories/{$category->id}/modifier";

        $this->followingRedirects()->from($editUrl)->put("/categories/{$category->id}", [
            'name' => 'Mon nouveau nom',
            'slug' => 'papeterie',
            'is_active' => '0',
        ])->assertOk()
            ->assertSee('value="Mon nouveau nom"', false)
            ->assertSee('Identifiant déjà utilisé par une catégorie.')
            ->assertDontSee('checked', false);

        $this->assertSame('Éclairage', $category->fresh()->name);
    }

    public function test_category_search_finds_an_accented_name_from_its_slug(): void
    {
        $this->actingAs(User::factory()->create());
        $this->createCategory('Éclairage de bureau', 'eclairage-de-bureau');
        $this->createCategory('Papeterie', 'papeterie');

        $this->get('/categories?q=eclairage')->assertOk()
            ->assertSee('Éclairage de bureau')
            ->assertDontSee('Papeterie');
    }

    public function test_category_deletion_warns_that_it_cascades_to_its_products(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Papeterie', 'papeterie');
        $product = $this->createProduct($category, 'Carnet');
        $otherProduct = $this->createProduct($this->createCategory('Bureau', 'bureau'), 'Lampe');

        $this->get("/categories/{$category->id}")->assertOk()
            ->assertSee('Les produits associés seront aussi supprimés.')
            ->assertSee('Confirmer la suppression');

        $this->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')->assertSessionHas('success');

        $this->assertModelMissing($category);
        $this->assertModelMissing($product);
        $this->assertModelExists($otherProduct);
    }

    public function test_product_can_be_created_and_read_with_its_category(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Éclairage', 'eclairage');

        $this->get('/produits/creer')->assertOk()->assertSee('Éclairage');

        $response = $this->post('/produits', [
            'name' => 'Lampe de bureau',
            'description' => 'Lampe en acier',
            'category_id' => $category->id,
            'price' => '29.50',
            'stock' => '4',
            'image' => 'https://example.com/lampe.jpg',
        ]);

        $product = Product::query()->sole();
        $this->assertSame('29.50', $product->price);
        $this->assertSame(4, $product->stock);
        $this->assertTrue($product->category->is($category));

        $response->assertRedirect("/produits/{$product->id}")->assertSessionHas('success');

        $this->get("/produits/{$product->id}")->assertOk()
            ->assertSee('Produit créé.')
            ->assertSee('Lampe de bureau')
            ->assertSee('Éclairage')
            ->assertSee('29,50')
            ->assertSee('src="https://example.com/lampe.jpg"', false);
    }

    public function test_products_can_be_filtered_by_name_and_category(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Papeterie', 'papeterie');
        $this->createProduct($category, 'Carnet kraft');
        $this->createProduct($category, 'Stylo encre');
        $this->createProduct($this->createCategory('Archives', 'archives'), 'Carnet de voyage');

        $this->get("/produits?q=Carnet&categorie={$category->id}")->assertOk()
            ->assertSee('Carnet kraft')
            ->assertDontSee('Stylo encre')
            ->assertDontSee('Carnet de voyage');
    }

    public function test_empty_filtered_page_links_to_the_first_page_with_filters(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Papeterie', 'papeterie');
        $this->createProduct($category, 'Carnet kraft');

        $this->get("/produits?q=Carnet&categorie={$category->id}&page=2")
            ->assertOk()
            ->assertSee('Aucun produit sur cette page')
            ->assertSee("q=Carnet&amp;categorie={$category->id}&amp;page=1", false);
    }

    public function test_product_edit_shows_existing_values_and_saves_changes(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Papeterie', 'papeterie');
        $anotherCategory = $this->createCategory('Bureau', 'bureau');
        $product = $this->createProduct($category, 'Carnet');

        $this->get("/produits/{$product->id}/modifier")->assertOk()
            ->assertSee('value="Carnet"', false)
            ->assertSee('value="12.50"', false)
            ->assertSee('value="3"', false)
            ->assertSee("value=\"{$category->id}\" selected", false);

        $this->put("/produits/{$product->id}", [
            'name' => 'Carnet relié',
            'category_id' => $anotherCategory->id,
            'price' => '19.75',
            'stock' => '0',
        ])->assertRedirect("/produits/{$product->id}")->assertSessionHas('success');

        $product->refresh();
        $this->assertSame('Carnet relié', $product->name);
        $this->assertSame('19.75', $product->price);
        $this->assertSame(0, $product->stock);
        $this->assertTrue($product->category->is($anotherCategory));
    }

    public function test_invalid_product_edit_reports_errors_and_keeps_submitted_values(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->createProduct($this->createCategory('Papeterie', 'papeterie'), 'Carnet');
        $editUrl = "/produits/{$product->id}/modifier";

        $this->followingRedirects()->from($editUrl)->put("/produits/{$product->id}", [
            'name' => 'Carnet saisi',
            'category_id' => 999,
            'price' => '9.999',
            'stock' => '-1',
            'image' => 'ftp://example.com/carnet.jpg',
        ])->assertOk()
            ->assertSee('value="Carnet saisi"', false)
            ->assertSee('Choisissez une catégorie existante.')
            ->assertSee('Le prix accepte deux décimales au maximum.')
            ->assertSee('Le stock doit être compris entre 0 et 4 294 967 295.')
            ->assertSee('Saisissez une URL commençant par http:// ou https://.');

        $this->assertSame('Carnet', $product->fresh()->name);
    }

    public function test_product_deletion_keeps_the_category(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->createCategory('Papeterie', 'papeterie');
        $product = $this->createProduct($category, 'Carnet');

        $this->delete("/produits/{$product->id}")
            ->assertRedirect('/produits')->assertSessionHas('success');

        $this->assertModelMissing($product);
        $this->assertModelExists($category);
        $this->get("/produits/{$product->id}")->assertNotFound();
    }

    private function createCategory(string $name, string $slug): Category
    {
        return Category::query()->create(['name' => $name, 'slug' => $slug, 'is_active' => true]);
    }

    private function createProduct(Category $category, string $name): Product
    {
        return $category->products()->create(['name' => $name, 'price' => '12.50', 'stock' => 3]);
    }
}
