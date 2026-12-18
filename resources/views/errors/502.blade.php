@extends('errors.layout')

@section('code', '502')
@section('accent', 'sky')
@section('tag', 'Bad Gateway')
@section('image', asset('images/sakpintu/error-500.webp'))
@section('image_alt', 'Tim teknis SAKPINTU menangani koneksi gateway')

@section('title', 'Koneksi antar server sedang terganggu')
@section('message', 'Layanan menerima respons tidak valid dari server penghubung. Silakan tunggu beberapa saat lalu muat ulang halaman.')

@section('actions')
    <button
        type="button"
        onclick="window.location.reload()"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Coba Muat Ulang
    </button>
@endsection
