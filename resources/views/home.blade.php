@extends('layouts.app')

@section('title', 'Home - My Portfolio')

@section('content')
@include('partials.responsive')

<section class="hero">
    <div class="container">
        <div class="row align-items-center min-vh-100 g-5">
            <div class="col-lg-7 order-2 order-lg-1">
                <p class="text-purple fw-semibold mb-2">HELLO, I'M</p>
                <h1 class="display-2 fw-bold">Muhammad Naufal <span>Malikulmulki</span></h1>
                <h3 class="text-light mb-4">Web Developer & Software Engineer</h3>
                <p class="lead text-secondary mb-4">Saya adalah seorang developer yang memiliki passion dalam membangun aplikasi web modern, responsif, dan mudah digunakan.</p>

                <div class="hero-actions d-flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-primary btn-lg px-4">About Me</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">Contact Me</a>
                    <a href="{{ asset('files/CV-Muhammad-Naufal-Malikulmulki.pdf') }}" class="btn btn-cv btn-lg px-4" download>
                        <i class="bi bi-download me-2"></i>Download CV
                    </a>
                </div>

                <div class="social-links mt-5">
                    <a href="https://github.com/naufalajaa" aria-label="GitHub"><i class="bi bi-github"></i></a>
                    <a href="https://www.linkedin.com/in/muhammad-naufal-malikulmulki-665509370/" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="https://www.instagram.com/inkarthur475/" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <div class="col-lg-5 text-center order-1 order-lg-2">
                <div class="profile-wrapper">
                    <img src="{{ asset('images/profilee.png') }}" alt="Muhammad Naufal" class="profile-image">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-purple fw-semibold">WHAT I DO</p>
            <h2 class="display-5 fw-bold">My Skills</h2>
        </div>

        <div class="row g-4">
            @foreach ([
                ['bi-code-slash', 'Web Development', 'Membuat aplikasi web menggunakan Laravel, PHP, Bootstrap dan JavaScript.'],
                ['bi-database', 'Database', 'Mengelola database menggunakan MySQL dan membuat query yang efisien.'],
                ['bi-window', 'UI / UX', 'Membuat tampilan website yang modern, responsif dan user friendly.'],
            ] as [$icon, $judul, $isi])
                <div class="col-md-6 col-lg-4">
                    <div class="skill-card h-100">
                        <i class="bi {{ $icon }}"></i>
                        <h4>{{ $judul }}</h4>
                        <p>{{ $isi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection