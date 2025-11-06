@extends('layouts.app')
@section('title','UTS – Versi A')

@section('content')

  {{-- First Frame jadi satu blok oranye --}}
  <div class="frame warna-orange text-black mb-3">
    <div class="fw-bold fs-5 mb-2">First Frame: Name and address</div>
    <p><strong>Nama:</strong> Haytsam Sakhrassalam</p>
    <p><strong>Alamat:</strong> Jl. Mawar No. 25, Jakarta</p>
    <p><strong>Email:</strong> haytsamsakhrassalam@gmail.com</p>
  </div>

  <div class="row g-0 mb-3">
    <div class="col-md-6">
      <div class="frame peach-tua h-100">
        <div class="frame-title">Second frame</div>
        <p><strong>Bulleted list of qualifications</strong></p>
        <ul class="mb-0">
          <li>Mahir HTML, CSS, dan Bootstrap</li>
          <li>Laravel Blade</li>
          <li>Desain responsif</li>
          <li>Clean code & teamwork</li>
        </ul>
      </div>
    </div>
    <div class="col-md-6">
      <div class="frame peach-tua h-100">
        <div class="frame-title">Third frame</div>
        <p><strong>Links to favourite sites</strong></p>
        <ul class="mb-0">
          <li><a target="_blank" href="https://getbootstrap.com">Bootstrap</a></li>
          <li><a target="_blank" href="https://laravel.com">Laravel</a></li>
          <li><a target="_blank" href="https://developer.mozilla.org">MDN Web Docs</a></li>
          <li><a target="_blank" href="https://github.com">GitHub</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="row g-0">
    <div class="col-md-4">
      <div class="frame peach-muda h-100">
        <div class="frame-title">Fourth frame</div>
        <p><strong>Scrolling message</strong></p>
        <div class="scroll-container"><div class="scroll-text">
          AKU CINTAH MERCUBUANAAAAAAAAAAAA
        </div></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="frame peach-muda h-100">
        <div class="frame-title">Fifth frame</div>
        <p><strong>Blinking reminders</strong></p>
        <p class="blink text-danger">DAN YAP</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="frame peach-muda h-100 text-center">
        <div class="frame-title">Sixth frame</div>
        <p><strong>Image</strong></p>
        <img class="img-fluid rounded"
             src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=600"
             alt="contoh gambar">
      </div>
    </div>
  </div>

  {{-- Navigasi Prev/Next konsisten --}}
  <div class="d-flex justify-content-between mt-4">
    <a class="btn btn-outline-secondary disabled" tabindex="-1" aria-disabled="true">← Prev</a>
    <a class="btn btn-primary" href="{{ route('uts.b') }}">Next →</a>
  </div>
@endsection
