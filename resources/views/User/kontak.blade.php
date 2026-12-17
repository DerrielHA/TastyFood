@extends('layouts.app')

@section('pageTitle', 'KONTAK KAMI')
@section('heroScroll', 'kontak')


@section('content')



<section class="container-ctc">

  <h1>KONTAK KAMI</h1>

  <form action="{{ route('kontak.kirim') }}" method="POST" id="contactForm">

    @csrf

    <div class="contact-form">

      <div class="left-form">

        <label for="contact-subject" class="sr-only">Subjek</label>
        <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Subject" minlength="3" maxlength="150" required @class(['is-invalid' => $errors->has('subject')]) aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}">

        @error('subject') <small>{{ $message }}</small> @enderror

        <label for="contact-name" class="sr-only">Nama</label>
        <input id="contact-name" type="text" name="nama" value="{{ old('nama') }}" placeholder="Name" minlength="2" maxlength="100" pattern="[^0-9]+" title="Nama tidak boleh mengandung angka" required @class(['is-invalid' => $errors->has('nama')]) aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}">

        @error('nama') <small>{{ $message }}</small> @enderror

        <label for="contact-email" class="sr-only">Email</label>
        <input id="contact-email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" maxlength="254" required @class(['is-invalid' => $errors->has('email')]) aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">

        @error('email') <small>{{ $message }}</small> @enderror

      </div>

      <div class="right-form">

        <label for="contact-message" class="sr-only">Pesan</label>
        <textarea id="contact-message" name="isi" placeholder="Message" minlength="10" maxlength="5000" required @class(['is-invalid' => $errors->has('isi')]) aria-invalid="{{ $errors->has('isi') ? 'true' : 'false' }}">{{ old('isi') }}</textarea>

        @error('isi') <small>{{ $message }}</small> @enderror

      </div>

    </div>

    <button type="submit" class="btn-kirim">KIRIM PESAN</button>

  </form>



  <div class="info-contact">

    <div class="contact-item">

      <img src="{{ asset('assets/Group 66@2x.png') }}" alt="Email">

      <h3>EMAIL</h3>

      <p>{{ $kontak->email ?? 'BELUM ADA EMAIL' }}</p>

    </div>



    <div class="contact-item">

      <img src="{{ asset('assets/Group 67@2x.png') }}" alt="Telepon">

      <h3>PHONE</h3>

      <p>{{ $kontak->phone ?? 'BELUM ADA PHONE' }}</p>

    </div>



    <div class="contact-item">

      <img src="{{ asset('assets/Group 68@2x.png') }}" alt="Lokasi">

      <h3>LOCATION</h3>

      <p>{{ $kontak->alamat ?? 'BELUM ADA LOCATION' }}</p>

    </div>

  </div>

  

  <div class="info-maps">

    @if($kontak && str_starts_with($kontak->maps ?? '', 'https://www.google.com/maps/embed'))
    <iframe title="Lokasi Tasty Food" src="{{ $kontak->maps }}" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    @endif

  </div>

  

</section>

@if(session('success') || session('error'))
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    Swal.fire({
      icon: @json(session('success') ? 'success' : 'error'),
      title: @json(session('success') ? 'Pesan Berhasil Dikirim!' : 'Pesan Gagal Dikirim!'),
      text: {{ Illuminate\Support\Js::from(session('success') ?: session('error')) }},
      confirmButtonText: 'OK',
      confirmButtonColor: '#000000'
    });
  </script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const invalid = form.querySelector('[aria-invalid="true"]');
  if (invalid) invalid.focus();
  form.addEventListener('submit', () => {
    const button = form.querySelector('[type="submit"]');
    button.disabled = true;
    button.textContent = 'MENGIRIM...';
  });
});
</script>

@endsection

