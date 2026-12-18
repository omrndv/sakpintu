@extends('errors.layout')

@section('code', '401')
@section('accent', 'amber')
@section('tag', 'Perlu Masuk Akun')
@section('image', asset('images/sakpintu/error-403.webp'))
@section('image_alt', 'Petugas keamanan SAKPINTU meminta verifikasi akun')

@section('title', 'Anda perlu masuk akun terlebih dahulu')
@section('message', 'Halaman atau layanan ini hanya dapat diakses setelah identitas Anda terverifikasi. Silakan masuk menggunakan akun SAKPINTU Anda untuk melanjutkan.')

@section('actions')
    <a
        href="{{ route('login') }}"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Masuk ke Akun
    </a>
@endsection
