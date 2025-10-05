@extends('layouts.app')

@section('title', 'Discover Delicious Recipes')

@section('hero')
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 mb-4">Discover & Share Amazing Recipes</h1>
        <p class="lead mb-4">Join our community of food lovers and share your favorite recipes with the world</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-3">Join Now</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Sign In</a>
        @else
            <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-lg">Share Your Recipe</a>
        @endguest
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="row mb-5">
        <div class="col-md-6">
            <h2 class="mb-4">Latest Recipes</h2>
        </div>
        <div class="col-md-6 text-md-end">
            @auth
            <a href="{{ route('recipes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Share New Recipe
            </a>
            @endauth
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($recipes as $recipe)
        <div class="col">
            <div class="recipe-card card h-100">
                @if($recipe->image)
                    <img src="{{ asset('storage/' . $recipe->image) }}" class="card-img-top" alt="{{ $recipe->title }}">
                @else
                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                @endif
                <div class="card-body">
                    <div class="mb-2">
                        <span class="text-muted">
                            <i class="fas fa-clock me-1"></i> {{ $recipe->cooking_time }}
                        </span>
                    </div>
                    <h5 class="card-title">{{ $recipe->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($recipe->description, 100) }}</p>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="author-info">
                            <i class="fas fa-user-circle fa-2x text-muted"></i>
                            <span class="ms-2 text-muted">{{ $recipe->user->name }}</span>
                        </div>
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-primary">
                            <i class="fas fa-eye me-1"></i> View
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $recipes->links() }}
    </div>
</div>
@endsection