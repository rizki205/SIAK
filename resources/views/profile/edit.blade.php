@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <!-- Informasi Profil -->
            <section class="mb-5">
                <header class="mb-4">
                    <h2 class="h4 text-gray-900">{{ __('Informasi Profil') }}</h2>
                    <p class="text-muted">
                        {{ __("Perbarui informasi profil dan alamat email Anda.") }}
                    </p>
                </header>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('Nama') }}</label>
                        <input id="name" name="name" type="text" class="form-control"
                               value="{{ old('name', $user->name) }}" required autofocus>
                        @error('name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email') }}</label>
                        <input id="email" name="email" type="email" class="form-control"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2">
                                <p class="text-muted">
                                    {{ __('Alamat email Anda belum terverifikasi.') }}
                                    <button form="send-verification" class="btn btn-link p-0">
                                        {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                                    </button>
                                </p>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="text-success">
                                        {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Simpan bisa untuk Admin & Perangkat -->
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'perangkat')
                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                            @if (session('status') === 'profile-updated')
                                <p class="text-muted mb-0">{{ __('Tersimpan.') }}</p>
                            @endif
                        </div>
                    @endif
                </form>
            </section>

            <!-- Perbarui Password (Admin & Perangkat) -->
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'perangkat')
                <section class="mb-5">
                    <header class="mb-4">
                        <h2 class="h4 text-gray-900">{{ __('Perbarui Password') }}</h2>
                        <p class="text-muted">
                            {{ __('Pastikan akun Anda menggunakan password yang panjang dan acak untuk tetap aman.') }}
                        </p>
                    </header>

                    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="update_password_current_password" class="form-label">{{ __('Password Saat Ini') }}</label>
                            <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="update_password_password" class="form-label">{{ __('Password Baru') }}</label>
                            <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="update_password_password_confirmation" class="form-label">{{ __('Konfirmasi Password') }}</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                            @error('password_confirmation', 'updatePassword')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                            @if (session('status') === 'password-updated')
                                <p class="text-muted mb-0">{{ __('Tersimpan.') }}</p>
                            @endif
                        </div>
                    </form>
                </section>
            @endif

        </div>
    </div>
</div>
@endsection
