
@extends('web.layouts.base')

@section('content')
<section class="hero" style="background:url('{{ asset("banner/banner.png") }}')">
    <div class="hero-overlay"></div>

    <div class="hero-content container">
        <h1 class="display-5 fw-bold">Pre-enrollment for</h1>
        <p class="fs-4 mt-2"> आवेदन</p>

        <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('registration') }}" class="btn btn-primary btn-lg px-4">
                Apply 
            </a>
            <a href="#" class="btn btn-outline-light btn-lg px-4">
                Edit
            </a>
        </div>
    </div>
</section>

<!-- ====================== TYPE OF APPLICATION ====================== -->
<section class="py-5">
    <div class="container text-center">

        <h2 class="fw-bold">Type of Application</h2>
        <p class="text-muted">Please choose your application type</p>

        <div class="row g-4 mt-4 justify-content-center">

            <!-- Card -->
            <div class="col-md-5">
                <div class="card-custom bg-white">
                    <img src="passport-icon.png" height="60" alt="">
                    <h4 class="mt-3">First Issuance</h4>
                    <p>पहिलो पटक राहदानी लिन</p>
                    <small>Passport First Issuance</small>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card-custom bg-white">
                    <img src="passport-icon.png" height="60" alt="">
                    <h4 class="mt-3">Renewal</h4>
                    <p>म्याद सकिएको राहदानी नवीकरण गर्न</p>
                    <small>Passport Renewal</small>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card-custom bg-white">
                    <img src="passport-icon.png" height="60" alt="">
                    <h4 class="mt-3">Replacement (Lost/Stolen)</h4>
                    <p>हराएको/चोरिएको राहदानीको सट्टामा</p>
                    <small>Passport Replacement (Lost/Stolen)</small>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card-custom bg-white">
                    <img src="passport-icon.png" height="60" alt="">
                    <h4 class="mt-3">Replacement (Damaged)</h4>
                    <p>बिग्रेको राहदानीको सट्टामा</p>
                    <small>Replacement (Damaged)</small>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection