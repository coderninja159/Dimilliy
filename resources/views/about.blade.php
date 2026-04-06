@extends('layouts.app')

@section('title', 'About Us - Dimilliy')

@section('content')
<section class="hero-gradient py-5">
    <div class="container text-center text-white py-5">
        <h1 class="display-4 fw-bold">About Dimilliy</h1>
        <p class="lead opacity-90">Where tradition meets modern elegance</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?w=600&h=500&fit=crop" 
                     alt="Our Story" class="img-fluid rounded-4 shadow-lg">
            </div>
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold text-gradient mb-4">Our Story</h2>
                <p class="text-muted mb-4">Founded with a passion for preserving Uzbek cultural heritage while embracing contemporary fashion trends, Dimilliy has become a trusted destination for women's traditional clothing and premium cosmetics.</p>
                <p class="text-muted mb-4">We work directly with skilled artisans across Uzbekistan to bring you authentic, high-quality national clothing that tells a story of craftsmanship and tradition. Each piece in our collection is carefully selected to ensure it meets our standards of quality and authenticity.</p>
                <p class="text-muted">Our cosmetic line complements our fashion collection, offering products that enhance natural beauty while being gentle and effective.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: linear-gradient(135deg, #fff5f7, #ffffff);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-gradient">Our Values</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-custom p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-heart fa-3x" style="color: var(--primary-pink);"></i>
                    </div>
                    <h5 class="fw-bold">Authenticity</h5>
                    <p class="text-muted">We honor traditional craftsmanship and source genuine products from trusted artisans.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-custom p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-gem fa-3x" style="color: var(--primary-pink);"></i>
                    </div>
                    <h5 class="fw-bold">Quality</h5>
                    <p class="text-muted">Every product undergoes rigorous quality checks to ensure it meets our high standards.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-custom p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x" style="color: var(--primary-pink);"></i>
                    </div>
                    <h5 class="fw-bold">Community</h5>
                    <p class="text-muted">We support local artisans and contribute to the preservation of cultural heritage.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
