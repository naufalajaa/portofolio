@extends('layouts.app')

@section('title', 'About Me - My Portfolio')

@section('content')

<section class="page-header">

    <div class="container text-center">

        <p class="text-purple fw-semibold">
            GET TO KNOW ME
        </p>

        <h1 class="display-4 fw-bold">
            About Me
        </h1>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5 text-center">

                <img
                    src="{{ asset('images/profilee.png') }}"
                    class="about-image"
                    alt="Profile"
                >

            </div>


            <div class="col-lg-7">

                <p class="text-purple fw-semibold">
                    ABOUT ME
                </p>

                <h2 class="display-6 fw-bold mb-4">
                    Passionate Web Developer
                </h2>

                <p class="text-secondary">
                    Saya adalah seorang web developer yang memiliki
                    ketertarikan dalam dunia teknologi dan pengembangan
                    aplikasi berbasis web.
                </p>

                <p class="text-secondary">
                    Saya senang mempelajari teknologi baru dan
                    membangun aplikasi yang dapat membantu menyelesaikan
                    berbagai permasalahan secara efektif.
                </p>


                <div class="row mt-4">

                    <div class="col-sm-6 mb-3">

                        <strong>Nama</strong>

                        <p class="text-secondary">
                            Muhammad Naufal Malikulmulki
                        </p>

                    </div>


                    <div class="col-sm-6 mb-3">

                        <strong>Email</strong>

                        <p class="text-secondary">
                            naufalajaa475@gmail.com
                        </p>

                    </div>


                    <div class="col-sm-6 mb-3">

                        <strong>Profession</strong>

                        <p class="text-secondary">
                            Web Developer
                        </p>

                    </div>


                    <div class="col-sm-6 mb-3">

                        <strong>Location</strong>

                        <p class="text-secondary">
                            Indonesia
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Experience -->

<section class="section">

    <div class="container">

        <div class="text-center mb-5">

            <p class="text-purple fw-semibold">
                MY JOURNEY
            </p>

            <h2 class="display-6 fw-bold">
                Experience
            </h2>

        </div>


        <div class="timeline">

            <div class="timeline-item">

                <span>2024 - Present</span>

                <h4>Web Developer</h4>

                <p>
                    Mengembangkan aplikasi web menggunakan
                    Laravel dan teknologi modern lainnya.
                </p>

            </div>


            <div class="timeline-item">

                <span>2020 - 2024</span>

                <h4>Junior Developer</h4>

                <p>
                    Membangun berbagai project website dan
                    mempelajari software development.
                </p>

            </div>

        </div>

    </div>

</section>

@endsection