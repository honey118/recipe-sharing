@extends('layouts.app')

@section('title', $recipe->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="recipe-detail">
                @if($recipe->image)
                    <img src="{{ asset('storage/' . $recipe->image) }}" class="img-fluid rounded mb-4 w-100" alt="{{ $recipe->title }}" style="max-height: 400px; object-fit: cover;">
                @endif

                <h1 class="mb-4">{{ $recipe->title }}</h1>
                
                <div class="author-info mb-4">
                    <i class="fas fa-user-circle fa-3x text-muted"></i>
                    <div class="ms-3">
                        <h6 class="mb-0">{{ $recipe->user->name }}</h6>
                        <small class="text-muted">Posted {{ $recipe->created_at->format('F j, Y') }}</small>
                    </div>
                </div>

                <div class="recipe-meta mb-4 p-3 bg-light rounded">
                    <div class="row text-center">
                        <div class="col">
                            <i class="fas fa-clock text-primary mb-2"></i>
                            <h6 class="mb-0">Cooking Time</h6>
                            <small>{{ $recipe->cooking_time }}</small>
                        </div>
                        <div class="col border-start">
                            <i class="fas fa-utensils text-primary mb-2"></i>
                            <h6 class="mb-0">Category</h6>
                            <small>Main Dish</small>
                        </div>
                        <div class="col border-start">
                            <i class="fas fa-users text-primary mb-2"></i>
                            <h6 class="mb-0">Serves</h6>
                            <small>4-6 people</small>
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <h4 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Description</h4>
                    <p class="lead">{{ $recipe->description }}</p>
                </div>

                <div class="mb-5">
                    <h4 class="mb-3"><i class="fas fa-list me-2 text-primary"></i>Ingredients</h4>
                    <div class="bg-light p-4 rounded">
                        <ul class="ingredient-list">
                            @foreach(explode("\n", $recipe->ingredients) as $ingredient)
                                @if(trim($ingredient))
                                    <li><i class="fas fa-check me-2 text-success"></i>{{ trim($ingredient) }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="mb-5">
                    <h4 class="mb-3"><i class="fas fa-tasks me-2 text-primary"></i>Instructions</h4>
                    <div class="instruction-steps">
                        @foreach(explode("\n", $recipe->instructions) as $index => $step)
                            @if(trim($step))
                                <div class="cooking-step">
                                    <h6 class="text-primary">Step {{ $index + 1 }}</h6>
                                    <p class="mb-0">{{ trim($step) }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                @can('update', $recipe)
                <div class="mt-5 text-center">
                    <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-primary me-2">
                        <i class="fas fa-edit me-2"></i>Edit Recipe
                    </a>
                    <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this recipe?')">
                            <i class="fas fa-trash me-2"></i>Delete Recipe
                        </button>
                    </form>
                </div>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection