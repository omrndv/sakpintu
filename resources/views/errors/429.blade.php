@extends('errors.layout')

@section('code', '429')
@section('accent', 'amber')
@section('tag', 'Batas Permintaan')
@section('image', asset('images/sakpintu/error-504.webp'))
@section('image_alt', 'Warga menunggu sejenak karena terlalu banyak permintaan')

@section('title', 'Terlalu banyak permintaan dalam waktu singkat')
@section('message', 'Untuk menjaga layanan tetap lancar bagi semua warga, sistem membatasi frekuensi permintaan sementara. Tunggu beberapa detik lalu coba kembali.')

@section('actions')
    <button
        type="button"
        onclick="window.location.reload()"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Coba Lagi Sekarang
    </button>
@endsection
