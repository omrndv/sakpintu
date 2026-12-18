@extends('errors.layout')

@section('code', '500')
@section('accent', 'sky')
@section('tag', 'Gangguan Server')
@section('image', asset('images/sakpintu/error-500.webp'))
@section('image_alt', 'Tim teknis SAKPINTU sedang memeriksa kendala server')

@section('title', 'Terjadi kendala pada sistem kami')
@section('message', 'Permintaan Anda belum dapat diproses saat ini. Tim teknis SAKPINTU telah menerima catatan kendala ini dan sedang menanganinya.')

@section('actions')
    <button
        type="button"
        onclick="window.location.reload()"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Muat Ulang Halaman
    </button>
    <a
        href="{{ url('/') }}"
        class="inline-flex min-h-[46px] items-center justify-center rounded-xl border border-[#C3E3D1] bg-[#EDF7F2] px-5 py-2.5 text-[0.86rem] font-bold text-[#0B5338] transition-colors hover:bg-[#DDF0E6]"
    >
        Ke Beranda
    </a>
@endsection
