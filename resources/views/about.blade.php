@extends('layouts.app')

@section('title', 'About Me - My Portfolio')

@section('content')

@include('partials.responsive')

<style>
    .info-card { border: 1px solid rgba(139,92,246,.25); border-radius: 14px; padding: 16px; height: 100%; transition: .2s; overflow-wrap: anywhere; }
    .info-card:hover { border-color: #8b5cf6; transform: translateY(-3px); }
    .skill-pill { border: 1px solid rgba(139,92,246,.5); border-radius: 50px; padding: 6px 16px; font-size: 14px; }
</style>

<section class="page-header">
    <div class="container text-center">
        <p class="text-purple fw-semibold">GET TO KNOW ME</p>
        <h1 class="display-4 fw-bold">About Me</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 text-center">
                <img src="{{ asset('images/profilee.png') }}" class="about-image img-fluid" alt="Muhammad Naufal Malikulmulki">
            </div>

            <div class="col-lg-7">
                <p class="text-purple fw-semibold">ABOUT ME</p>
                <h2 class="display-6 fw-bold mb-4">Passionate Web Developer</h2>
                <p class="text-secondary">Saya Muhammad Naufal Malikulmulki, web developer yang berfokus membangun aplikasi web yang rapi, responsif, dan mudah digunakan.</p>
                <p class="text-secondary">Saya senang mempelajari teknologi baru dan mengubah permasalahan menjadi solusi digital yang efektif.</p>

                <div class="d-flex flex-wrap gap-2 my-4">
                    @foreach (['Laravel', 'PHP', 'JavaScript', 'Bootstrap', 'MySQL'] as $skill)
                        <span class="skill-pill">{{ $skill }}</span>
                    @endforeach
                </div>

                <div class="row g-3 mb-4">
                    @foreach ([
                        ['bi-person', 'Nama', 'Muhammad Naufal Malikulmulki'],
                        ['bi-envelope', 'Email', 'naufalajaa475@gmail.com'],
                        ['bi-briefcase', 'Profession', 'Web Developer'],
                        ['bi-geo-alt', 'Location', 'Indonesia'],
                    ] as [$icon, $label, $value])
                        <div class="col-sm-6">
                            <div class="info-card">
                                <i class="bi {{ $icon }} text-purple me-2"></i><strong>{{ $label }}</strong>
                                <p class="text-secondary mb-0 mt-1">{{ $value }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="about-actions d-flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-primary px-4">Hubungi Saya</a>
                    <a href="{{ asset('files/CV-Muhammad-Naufal-Malikulmulki.pdf') }}" class="btn btn-cv px-4" download>
                        <i class="bi bi-download me-2"></i>Download CV
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-purple fw-semibold">MY JOURNEY</p>
            <h2 class="display-6 fw-bold">Experience</h2>
        </div>

        <div class="timeline">
            <div class="timeline-item">
                <span>2024 - Sekarang</span>
                <h4>Web Developer</h4>
                <p>Mengembangkan aplikasi web menggunakan Laravel dan teknologi modern lainnya.</p>
            </div>
            <div class="timeline-item">
                <span>2020 - 2024</span>
                <h4>Junior Developer</h4>
                <p>Membangun berbagai project website dan mempelajari software development.</p>
            </div>
        </div>
    </div>
</section>

@endsection