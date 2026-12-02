@extends('layouts.app')

@section('title', 'Recipebox')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Recipebox</h1>
        <p>Recipebox stores a dish, the minutes, the servings, and the steps.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Recipes</a>
        </div>
        <ul><li><strong>Dish</strong> — stored on each Recipe Manager record.</li><li><strong>Minutes</strong> — stored on each Recipe Manager record.</li><li><strong>Servings</strong> — stored on each Recipe Manager record.</li><li><strong>Steps</strong> — stored on each Recipe Manager record.</li></ul>
    </div>
</section>
@endsection
