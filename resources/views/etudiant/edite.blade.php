
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #e69b17;
            color: white;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
        }

        .back {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Modifier un étudiant</h1>

        <form>

            <label>Nom</label>
            <input type="text" name="nom" value="Mensah">

            <label>Prénom</label>
            <input type="text" name="prenom" value="Koffi">

            <label>Email</label>
            <input type="email" name="email" value="koffi@gmail.com">

            <label>Téléphone</label>
            <input type="tel" name="telephone" value="90123456">

            <label>Date de naissance</label>
            <input type="date" name="date_naissance" value="2002-05-12">

            <button type="button">
                Mettre à jour
            </button>

        </form>

        <a href="/etudiants" class="back">
            Retour à la liste des étudiants
        </a>

    </div>

</body>
</html>
