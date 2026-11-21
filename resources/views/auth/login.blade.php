@extends('layouts.app')

@section('title', 'Login - Kedai Kopi Senja')

@section('content')

<div class="login-page">
    <div class="login-frame">

        {{-- PANEL BRANDING --}}
        <section class="login-showcase" aria-label="Identitas Kedai Kopi Senja">
            <div class="login-showcase-orbit login-showcase-orbit-one"></div>
            <div class="login-showcase-orbit login-showcase-orbit-two"></div>
            <div class="login-showcase-glow"></div>

            <div class="login-showcase-brand">
                <div class="login-showcase-mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48" fill="none">
                        <path d="M9 19h25v11a9 9 0 0 1-9 9h-7a9 9 0 0 1-9-9V19Z" />
                        <path d="M34 22h3a5 5 0 0 1 0 10h-4M15 14c0-2.5 2.5-3 2.5-5.5M23 14c0-2.5 2.5-3 2.5-5.5" />
                        <path d="M12 43h26" />
                    </svg>
                </div>
                <div>
                    <p class="login-showcase-brand-name">Kedai Kopi Senja</p>
                    <p class="login-showcase-brand-caption">Coffee · Stories · Senja</p>
                </div>
            </div>

            <div class="login-showcase-copy">
                <p class="login-showcase-eyebrow">SELAMAT DATANG</p>
                <h1>
                    Secangkir cerita,
                    <span>sejuta inspirasi.</span>
                </h1>
                <p class="login-showcase-description">
                    Kelola kedai dengan lebih mudah.
                </p>
            </div>

            {{-- Ilustrasi cangkir dibuat dari SVG agar tetap ringan tanpa gambar eksternal. --}}
            <div class="login-showcase-art" aria-hidden="true">
                <svg viewBox="0 0 480 300" fill="none">
                    <ellipse cx="248" cy="255" rx="166" ry="23" fill="#B96F86" opacity=".16"/>
                    <circle cx="135" cy="154" r="105" fill="#E8B9C8" opacity=".28"/>
                    <circle cx="365" cy="102" r="56" fill="#D995AC" opacity=".18"/>
                    <path d="M163 196c17 17 51 27 88 27 41 0 77-12 94-31" stroke="#9E526C" stroke-width="3" stroke-linecap="round" opacity=".55"/>
                    <path d="M182 126h150v60c0 34-27 61-61 61h-28c-34 0-61-27-61-61v-60Z" fill="#FFF9F6" stroke="#87445D" stroke-width="4"/>
                    <path d="M332 139h17c23 0 37 15 37 35s-14 35-37 35h-22" stroke="#87445D" stroke-width="4" stroke-linecap="round"/>
                    <path d="M197 141h120" stroke="#DDA9B8" stroke-width="4" stroke-linecap="round"/>
                    <path d="M220 106c-12-16 9-23 0-39M257 106c-12-16 9-23 0-39M294 106c-12-16 9-23 0-39" stroke="#A85C77" stroke-width="4" stroke-linecap="round"/>
                    <path d="M157 250c27 11 58 16 94 16 43 0 81-7 111-20" stroke="#87445D" stroke-width="4" stroke-linecap="round" opacity=".7"/>
                    <path d="m100 74 6 13 13 6-13 6-6 13-6-13-13-6 13-6 6-13ZM391 184l5 10 10 5-10 5-5 10-5-10-10-5 10-5 5-10Z" fill="#A85C77" opacity=".72"/>
                    <path d="M83 214c13-12 26-12 39 0-13 12-26 12-39 0Z" stroke="#A85C77" stroke-width="3"/>
                    <path d="M101 202v24" stroke="#A85C77" stroke-width="2"/>
                </svg>
            </div>

            <div class="login-showcase-footer">
                <span class="login-showcase-footer-line"></span>
                <span>KEDAI KOPI SENJA</span>
            </div>
        </section>

        {{-- PANEL FORM LOGIN --}}
        <section class="login-form-panel">
            <div class="login-form-inner">

                <div class="login-form-heading">
                    <p class="login-form-eyebrow">KEDAI KOPI SENJA</p>
                    <h2>Masuk ke Akun</h2>
                    <p>Silakan login untuk melanjutkan.</p>
                </div>

                @if (session('status'))
                    <div data-dismissible-alert role="status" class="login-alert login-alert-success">
                        <span>{{ session('status') }}</span>
                        <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup pesan">×</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div data-dismissible-alert role="alert" class="login-alert login-alert-error">
                        <span>{{ $errors->first() }}</span>
                        <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup pesan">×</button>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="login-form">
                    @csrf

                    <div class="login-form-group">
                        <label for="username">Username</label>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan username"
                        >

                        @error('username')
                            <p class="login-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="password">Password</label>

                        <div class="password-field login-password-field">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                            >
                            <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Tampilkan password" aria-pressed="false">
                                <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.6"/>
                                    <circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.6"/>
                                </svg>
                                <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.2 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.7C3.8 8.2 2.5 12 2.5 12s3.3 6 9.5 6c1.1 0 2.1-.2 3-.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="login-remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="login-submit">
                        Masuk
                        <span aria-hidden="true">→</span>
                    </button>
                </form>

                <p class="login-form-footer">
                    © {{ date('Y') }} Kedai Kopi Senja
                </p>
            </div>
        </section>

    </div>
</div>

@endsection
