@extends('errors.layout')

@section('code', '403')
@section('accent', 'red')
@section('tag', 'Akses Dibatasi')
@section('image', asset('images/sakpintu/error-403.webp'))
@section('image_alt', 'Petugas keamanan SAKPINTU memberi isyarat akses dibatasi')

@section('title', 'Maaf, Anda tidak memiliki izin akses')
@section('message')
    {{ filled($exception?->getMessage()) ? $exception->getMessage() : 'Halaman ini khusus untuk peran atau instansi tertentu. Jika Anda merasa ini kekeliruan, silakan periksa kembali akun yang sedang aktif.' }}
@endsection

@section('hint')
    <strong class="font-bold text-[#111827]">Tips:</strong> Pastikan Anda masuk dengan akun yang sesuai wewenang (Warga, CS, Instansi, atau Super Admin).
@endsection

@section('actions')
    <a
        href="{{ auth()->check() && auth()->user()->isStaff() ? route('admin.portal') : (auth()->check() ? route('portal.warga') : url('/')) }}"
        class="btn-gov min-h-[46px] !rounded-xl px-6 py-2.5 text-[0.88rem] font-bold"
    >
        Kembali ke Dashboard
    </a>
@endsection
