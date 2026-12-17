@extends('layouts.admin')

@section('title', 'Radar Peta Admin - SAKPINTU')

@section('content')
    <section
        x-data="{ officeQuery: '', officeCity: 'Semua', officeRadar: 'all' }"
        class="space-y-4"
    >
        <div class="flex flex-col gap-2.5 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs sm:flex-row sm:items-center">
            <div class="flex flex-1 items-center gap-2 rounded-xl border border-black/12 bg-[#F6F7F5] px-3 py-2">
                <i data-lucide="search" class="h-4 w-4 text-[#94A3B8]"></i>
                <input type="text" x-model="officeQuery" placeholder="Cari nama kantor atau alamat..." class="w-full border-0 bg-transparent text-[0.82rem] text-[#111827] focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex">
                <select x-model="officeCity" class="rounded-xl border border-black/12 bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827]">
                    <option value="Semua">Semua Kota</option>
                    @foreach ($offices->pluck('city')->unique() as $cityName)
                        <option value="{{ $cityName }}">{{ $cityName }}</option>
                    @endforeach
                </select>
                <select x-model="officeRadar" class="rounded-xl border border-black/12 bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827]">
                    <option value="all">Semua Warna</option>
                    <option value="green">Hijau</option>
                    <option value="yellow">Kuning</option>
                    <option value="red">Merah</option>
                    <option value="black">Hitam</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach ($offices as $office)
                <form
                    action="{{ route('admin.office.radar', $office) }}"
                    method="POST"
                    x-show="(officeCity === 'Semua' || officeCity === @js($office->city)) && (officeRadar === 'all' || officeRadar === @js($office->radar_level)) && (officeQuery === '' || @js(mb_strtolower($office->name.' '.$office->city.' '.$office->category_label)).includes(officeQuery.toLowerCase()))"
                    class="space-y-3 rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs"
                >
                    @csrf
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-semibold text-[#6B7280]">{{ $office->city }} · {{ $office->category_label }}</p>
                            <h3 class="text-[0.9rem] font-bold text-[#111827]">{{ $office->name }}</h3>
                        </div>
                        <span class="font-mono-num shrink-0 rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $office->radar_level === 'green' ? 'bg-emerald-100 text-emerald-900' : ($office->radar_level === 'yellow' ? 'bg-amber-100 text-amber-900' : ($office->radar_level === 'red' ? 'bg-red-100 text-red-900' : 'bg-[#111827] text-white')) }}">
                            {{ $office->clean_rate }}%
                        </span>
                    </div>
                    <div class="grid grid-cols-12 gap-2.5">
                        <div class="col-span-4">
                            <label class="block text-[0.68rem] font-semibold text-[#6B7280]">Skor (%)</label>
                            <input type="number" name="clean_rate" min="0" max="100" value="{{ $office->clean_rate }}" class="font-mono-num mt-1 w-full rounded-lg border border-black/15 px-2.5 py-1.5 text-[0.82rem] font-bold">
                        </div>
                        <div class="col-span-8">
                            <label class="block text-[0.68rem] font-semibold text-[#6B7280]">Catatan Peta</label>
                            <textarea name="pungli_note" rows="2" class="mt-1 w-full rounded-lg border border-black/15 px-2.5 py-1.5 text-[0.78rem] leading-snug">{{ $office->pungli_note }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn-gov px-3.5 py-1.5 text-[0.75rem] font-bold">
                        Simpan Perubahan
                    </button>
                </form>
            @endforeach
        </div>
    </section>
@endsection
