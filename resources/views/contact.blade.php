@extends('layouts.app')

@section('title', 'Contact - My Portfolio')

@section('content')

<section class="page-header">


<div class="container text-center">

    <p class="text-purple fw-semibold">
        GET IN TOUCH
    </p>

    <h1 class="display-4 fw-bold">
        Contact Me
    </h1>

</div>


</section>

<section class="section">


<div class="container">

    <div class="row g-5">

        <!-- Contact Information -->
        <div class="col-lg-5">

            <p class="text-purple fw-semibold">
                CONTACT
            </p>

            <h2 class="display-6 fw-bold mb-4">
                Let's Work Together
            </h2>

            <p class="text-secondary mb-5">
                Punya project atau ingin berdiskusi?
                Jangan ragu untuk menghubungi saya.
            </p>


            <div class="contact-info">

                <div class="contact-item">

                    <i class="bi bi-envelope"></i>

                    <div>
                        <h6>Email</h6>
                        <p>naufalajaa475@gmail.com</p>
                    </div>

                </div>


                <div class="contact-item">

                    <i class="bi bi-phone"></i>

                    <div>
                        <h6>Phone</h6>
                        <p>+62 895 3583 60506</p>
                    </div>

                </div>


                <div class="contact-item">

                    <i class="bi bi-geo-alt"></i>

                    <div>
                        <h6>Location</h6>
                        <p>Indonesia</p>
                    </div>

                </div>

            </div>

        </div>


        <!-- Contact Form -->
        <div class="col-lg-7">

            <div class="contact-card">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"
                        ></button>
                    </div>
                @endif


                {{-- Error Message --}}
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">

                        <strong>
                            <i class="bi bi-exclamation-circle me-2"></i>
                            Pesan gagal dikirim.
                        </strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif


                <form
                    action="{{ route('contact.send') }}"
                    method="POST"
                >

                    @csrf


                    <div class="row">

                        <!-- Nama -->
                        <div class="col-md-6 mb-3">

                            <label
                                for="nama"
                                class="form-label"
                            >
                                Nama
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                placeholder="Nama Anda"
                                value="{{ old('nama') }}"
                                required
                            >

                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- Email -->
                        <div class="col-md-6 mb-3">

                            <label
                                for="email"
                                class="form-label"
                            >
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="email@example.com"
                                value="{{ old('email') }}"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <!-- Subject -->
                    <div class="mb-3">

                        <label
                            for="subject"
                            class="form-label"
                        >
                            Subject
                        </label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            class="form-control @error('subject') is-invalid @enderror"
                            placeholder="Subject"
                            value="{{ old('subject') }}"
                            required
                        >

                        @error('subject')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- Pesan -->
                    <div class="mb-4">

                        <label
                            for="pesan"
                            class="form-label"
                        >
                            Pesan
                        </label>

                        <textarea
                            id="pesan"
                            name="pesan"
                            class="form-control @error('pesan') is-invalid @enderror"
                            rows="6"
                            placeholder="Tulis pesan Anda..."
                            required
                        >{{ old('pesan') }}</textarea>

                        @error('pesan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- Submit -->
                    <button
                        type="submit"
                        class="btn btn-primary px-4"
                    >
                        <i class="bi bi-send me-2"></i>
                        Kirim Pesan
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


</section>

@endsection
