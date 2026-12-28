@extends('layouts.app')

@section('title', 'Contact - My Portfolio')

@section('content')

@include('partials.responsive')

<style>
    .popup { border: 0; border-radius: 20px; padding: 36px 28px; width: min(90vw, 400px); margin: auto; text-align: center; background: #fff; color: #1f2937; box-shadow: 0 25px 60px rgba(0,0,0,.35); }
    .popup[open] { animation: muncul .25s ease-out; }
    .popup::backdrop { background: rgba(0,0,0,.6); backdrop-filter: blur(4px); }
    .popup i { font-size: 56px; }
    @keyframes muncul { from { opacity: 0; transform: scale(.9); } }
</style>

<section class="page-header">
    <div class="container text-center">
        <p class="text-purple fw-semibold">GET IN TOUCH</p>
        <h1 class="display-4 fw-bold">Contact Me</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-5">
                <p class="text-purple fw-semibold">CONTACT</p>
                <h2 class="display-6 fw-bold mb-4">Let's Work Together</h2>
                <p class="text-secondary mb-5">Punya project atau ingin berdiskusi? Jangan ragu untuk menghubungi saya.</p>

                <div class="contact-info">
                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <div><h6>Email</h6><p><a class="text-reset text-decoration-none" href="mailto:naufalajaa475@gmail.com">naufalajaa475@gmail.com</a></p></div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-phone"></i>
                        <div><h6>Phone</h6><p><a class="text-reset text-decoration-none" href="https://wa.me/62895358360506">+62 895 3583 60506</a></p></div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <div><h6>Location</h6><p>Indonesia</p></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-card">
                    <form id="contactForm" action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">

                        <div class="row">
                            @foreach (['nama' => ['Nama', 'text', 'Nama Anda'], 'email' => ['Email', 'email', 'email@example.com']] as $name => [$label, $type, $hint])
                                <div class="col-md-6 mb-3">
                                    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
                                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" maxlength="100"
                                           class="form-control @error($name) is-invalid @enderror"
                                           placeholder="{{ $hint }}" value="{{ old($name) }}" required>
                                    @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" id="subject" name="subject" maxlength="120"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   placeholder="Subject" value="{{ old('subject') }}" required>
                            @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea id="pesan" name="pesan" rows="6" minlength="10" maxlength="1000"
                                      class="form-control @error('pesan') is-invalid @enderror"
                                      placeholder="Tulis pesan Anda..." required>{{ old('pesan') }}</textarea>
                            @error('pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-secondary"><span id="hitung">0</span>/1000</small>
                        </div>

                        <button type="submit" id="tombol" class="btn btn-primary px-4">
                            <i class="bi bi-send me-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@if (session('success') || session('error') || $errors->any())
    @php $sukses = session()->has('success'); @endphp
    <dialog id="popup" class="popup">
        <i class="bi {{ $sukses ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }}"></i>
        <h4 class="fw-bold mt-3">{{ $sukses ? 'Pesan Terkirim!' : 'Pesan Gagal Dikirim' }}</h4>
        <p class="mb-4">{{ session('success') ?? session('error') ?? $errors->first() }}</p>
        <form method="dialog">
            <button class="btn btn-primary px-5">OK</button>
        </form>
    </dialog>
@endif

<script>
(() => {
    document.getElementById('popup')?.showModal();

    const form = document.getElementById('contactForm');
    const tombol = document.getElementById('tombol');
    const pesan = document.getElementById('pesan');
    const hitung = () => document.getElementById('hitung').textContent = pesan.value.length;
    const awal = tombol.innerHTML;

    pesan.addEventListener('input', hitung);
    hitung();

    form.addEventListener('submit', () => {
        tombol.disabled = true;
        tombol.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
    });

    window.addEventListener('pageshow', () => {
        tombol.disabled = false;
        tombol.innerHTML = awal;
    });
})();
</script>

@endsection