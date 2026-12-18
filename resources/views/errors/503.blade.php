@extends('errors.layout')

@section('code', '503')
@section('accent', 'sky')
@section('tag', 'Pemeliharaan Sistem')
@section('image', asset('images/sakpintu/error-500.webp'))
@section('image_alt', 'Tim teknis SAKPINTU melakukan pemeliharaan sistem')

@section('title', 'SAKPINTU sedang dalam pemeliharaan')
@section('message', 'Kami sedang melakukan pembaruan untuk meningkatkan keandalan layanan publik. Silakan kembali beberapa menit lagi.')

@section('actions')
    <button
        type="button"
        onclick="window.location.reload()"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Periksa Kembali
    </button>
@endsection
