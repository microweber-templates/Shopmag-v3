@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h1 class="mb-3">New Arrivals</h1>
                        <p>Women Collection</p>
                        <p>Men Collection</p>
                    </div>
                    <div class="col-lg-3"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/layouts/gallery-1-1.jpg') }}" alt=""/></div>
                    <div class="col-lg-3"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/layouts/gallery-1-6.jpg') }}" alt=""/></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row gy-4">
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-2.jpg') }}" alt=""/><h2 class="h4">Women Jacket</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-3.jpg') }}" alt=""/><h2 class="h4">Men shirt blue</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-4.jpg') }}" alt=""/><h2 class="h4">Modern Golder Watch</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-5.jpg') }}" alt=""/><h2 class="h4">JBL speaker WI-FI</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-2.jpg') }}" alt=""/><h2 class="h4">3D Sound Speaker</h2></div>
                </div>
            </div>
        </section>
    </div>

@endsection
