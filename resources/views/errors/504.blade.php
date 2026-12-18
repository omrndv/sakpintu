@extends('errors.layout')

@section('code', '504')
@section('accent', 'amber')
@section('tag', 'Gateway Timeout')
@section('image', asset('images/sakpintu/error-504.webp'))
@section('image_alt', 'Warga melihat jam tangan menunggu respons server yang habis waktu')

@section('title', 'Waktu tunggu koneksi ke server habis')
@section('message', 'Server membutuhkan waktu lebih lama dari biasanya untuk merespons permintaan Anda. Silakan muat ulang halaman atau coba kembali beberapa saat lagi.')

@section('hint')
    <strong class="font-bold text-[#111827]">Saran:</strong> Periksa kestabilan koneksi internet Anda, lalu tekan tombol <span class="font-semibold">Coba Muat Ulang</span> di bawah.
@endsection

@section('actions')
    <button
        type="button"
        onclick="window.location.reload()"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Coba Muat Ulang
    </button>
    <a
        href="{{ url('/') }}"
        class="inline-flex min-h-[46px] items-center justify-center rounded-xl border border-[#C3E3D1] bg-[#EDF7F2] px-5 py-2.5 text-[0.86rem] font-bold text-[#0B5338] transition-colors hover:bg-[#DDF0E6]"
    >
        Ke Beranda
    </a>
@endsection
