@extends('errors.layout')

@section('code', '404')
@section('accent', 'emerald')
@section('tag', 'Tidak Ditemukan')
@section('image', asset('images/sakpintu/error-404.webp'))
@section('image_alt', 'Warga melihat peta mencari halaman yang tidak ditemukan')

@section('title', 'Halaman yang Anda cari tidak ditemukan')
@section('message', 'Tautan mungkin sudah dipindahkan, dihapus, atau ada salah ketik pada alamat URL. Mari kembali ke pintu utama untuk melanjutkan layanan.')

@section('actions')
    <a
        href="{{ url('/') }}"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Kembali ke Beranda
    </a>
@endsection
