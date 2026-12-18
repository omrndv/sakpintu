@extends('errors.layout')

@section('code', '419')
@section('accent', 'amber')
@section('tag', 'Sesi Kedaluwarsa')
@section('image', asset('images/sakpintu/error-504.webp'))
@section('image_alt', 'Warga memeriksa jam tangan karena sesi halaman kedaluwarsa')

@section('title', 'Sesi halaman telah kedaluwarsa')
@section('message', 'Demi keamanan data Anda, formulir yang terlalu lama terbuka otomatis berakhir. Muat ulang halaman untuk mendapatkan token sesi baru yang aman.')

@section('actions')
    <button
        type="button"
        onclick="window.location.reload()"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Muat Ulang Halaman
    </button>
@endsection
