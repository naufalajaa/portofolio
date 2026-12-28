@extends('layouts.app')

@section('title', 'Home - My Portfolio')

@section('content')

<section class="hero">

    <div class="container">

        <div class="row align-items-center min-vh-100">

            <div class="col-lg-7">

                <p class="text-purple fw-semibold mb-2">
                    HELLO, I'M
                </p>

                <h1 class="display-2 fw-bold">
                    Muhammad Naufal
                    <span>Malikulmulki</span>
                </h1>

                <h3 class="text-light mb-4">
                    Web Developer & Software Engineer
                </h3>

                <p class="lead text-secondary mb-4">
                    Saya adalah seorang developer yang memiliki passion
                    dalam membangun aplikasi web modern, responsif,
                    dan mudah digunakan.
                </p>

                <div class="d-flex gap-3">

                    <a href="{{ route('about') }}"
                       class="btn btn-primary btn-lg px-4">
                        About Me
                    </a>

                    <a href="{{ route('contact') }}"
                       class="btn btn-outline-light btn-lg px-4">
                        Contact Me
                    </a>

                    <a href="{{ asset('files/CV-Muhammad-Naufal-Malikulmulki.pdf') }}"
                    class="btn btn-cv btn-lg px-4"
                    download>
                        <i class="bi bi-file-earmark-pdf me-2"></i>
                        Download CV
                        <i class="bi bi-download ms-2"></i>
                    </a>


                </div>

                <div class="social-links mt-5">

                    <a href="https://github.com/naufalajaa">
                        <i class="bi bi-github"></i>
                    </a>

                    <a href="https://www.linkedin.com/in/muhammad-naufal-malikulmulki-665509370/">
                        <i class="bi bi-linkedin"></i>
                    </a>

                    <a href="https://www.instagram.com/inkarthur475/">
                        <i class="bi bi-instagram"></i>
                    </a>

                </div>

            </div>

            <div class="col-lg-5 text-center">

                <div class="profile-wrapper">

                    <img
                        src="{{ asset('images/profilee.png') }}"
                        alt="Profile"
                        class="profile-image"
                    >

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Skills -->

<section class="section">

    <div class="container">

        <div class="text-center mb-5">

            <p class="text-purple fw-semibold">
                WHAT I DO
            </p>

            <h2 class="display-5 fw-bold">
                My Skills
            </h2>

        </div>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="skill-card">

                    <i class="bi bi-code-slash"></i>

                    <h4>Web Development</h4>

                    <p>
                        Membuat aplikasi web menggunakan Laravel,
                        PHP, Bootstrap dan JavaScript.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="skill-card">

                    <i class="bi bi-database"></i>

                    <h4>Database</h4>

                    <p>
                        Mengelola database menggunakan MySQL
                        dan membuat query yang efisien.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="skill-card">

                    <i class="bi bi-window"></i>

                    <h4>UI / UX</h4>

                    <p>
                        Membuat tampilan website yang modern,
                        responsif dan user friendly.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection