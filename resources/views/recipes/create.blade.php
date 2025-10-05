@extends('layouts.app')

@section('title', 'Share Your Recipe')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="recipe-detail">
                <h1 class="text-center mb-4">Share Your Recipe</h1>
                <p class="text-center text-muted mb-5">Share your culinary masterpiece with our community of food lovers</p>

                <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="image" class="form-label d-block">
                            <div class="text-center p-4 rounded bg-light mb-2" style="border: 2px dashed #dee2e6;">
                                <i class="fas fa-upload fa-2x text-muted mb-2"></i>
                                <p class="mb-0">Click to upload recipe image</p>
                                <small class="text-muted">(Optional but recommended)</small>
                            </div>
                        </label>
                        <input type="file" class="form-control d-none @error('image') is-invalid @enderror" id="image" name="image">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="title" class="form-label">
                            <i class="fas fa-utensils me-2"></i>Recipe Title
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required 
                               placeholder="e.g., Homemade Chocolate Chip Cookies">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">
                            <i class="fas fa-info-circle me-2"></i>Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" required
                                  placeholder="Tell us about your recipe...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cooking_time" class="form-label">
                            <i class="fas fa-clock me-2"></i>Cooking Time
                        </label>
                        <input type="text" class="form-control @error('cooking_time') is-invalid @enderror" 
                               id="cooking_time" name="cooking_time" value="{{ old('cooking_time') }}" required
                               placeholder="e.g., 30 minutes">
                        @error('cooking_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="ingredients" class="form-label">
                            <i class="fas fa-list me-2"></i>Ingredients
                        </label>
                        <textarea class="form-control @error('ingredients') is-invalid @enderror" 
                                  id="ingredients" name="ingredients" rows="6" required
                                  placeholder="Enter each ingredient on a new line:
2 cups all-purpose flour
1 cup sugar
1/2 cup butter
...">{{ old('ingredients') }}</textarea>
                        @error('ingredients')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="instructions" class="form-label">
                            <i class="fas fa-tasks me-2"></i>Instructions
                        </label>
                        <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                  id="instructions" name="instructions" rows="8" required
                                  placeholder="Enter each step on a new line:
1. Preheat the oven to 350°F
2. Mix dry ingredients in a bowl
3. Add wet ingredients and mix well
...">{{ old('instructions') }}</textarea>
                        @error('instructions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-share me-2"></i>Share Recipe
                        </button>
                        <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary btn-lg px-5 ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.querySelector('label[for="image"] div');
            preview.innerHTML = `
                <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;">
                <p class="mt-2 mb-0">Click to change image</p>
            `;
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>
@endsection