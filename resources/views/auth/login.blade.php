@extends('landing.layouts.index')

@section('title', 'Masuk')
@push('style')
    <style>
        .recaptcha-container {
            display: flex;
            justify-content: center;
            /* Mengatur elemen anak agar berada di tengah secara horizontal */
            align-items: center;
            /* (Opsional) Mengatur elemen anak agar berada di tengah secara vertikal */
        }
    </style>
@endpush

@section('content')
    <section class="login footer-padding">
        <div class="container">
            <div class="login-section">
                <div class="review-form">
                    <h5 class="comment-title">Masuk</h5>
                    <form method="POST" action="{{ route('login') }}" id="login-form">
                        @csrf
                        <div class="review-inner-form ">
                            <div class="review-form-name">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan email"
                                    value="{{ old('email') }}" name="email" autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="review-form-name">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi" autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="login-btn text-center">
                            <button type="submit" class="shop-btn text-white">Masuk</button>
                            <span class="shop-account">Belum punya akun?<a href="{{ route('register') }}">Daftar
                                    disini</a></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
