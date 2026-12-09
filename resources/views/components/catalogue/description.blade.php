@props(['value' => null])

@php($description = old('description', $value))

<div class="field">
    <label for="description">Description <span class="field-optional">Facultatif</span></label>
    <textarea class="control" id="description" name="description" rows="4" maxlength="5000"
              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ is_string($description) ? $description : '' }}</textarea>
    @error('description')
        <p class="field-error" id="description-error">{{ $message }}</p>
    @enderror
</div>
