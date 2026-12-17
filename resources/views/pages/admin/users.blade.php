@extends('layouts.admin')

@section('title', 'Role & Akun Admin - SAKPINTU')

@section('content')
    <section class="space-y-3">
        @foreach ($users as $u)
            @php
                $isSelf = $u->is($user);
                $normalizedRole = \App\Enums\UserRole::tryFrom((string) $u->role)?->value ?? \App\Enums\UserRole::Citizen->value;
            @endphp
            <form
                action="{{ route('admin.user.role', $u) }}"
                method="POST"
                x-data="{ role: '{{ $normalizedRole }}' }"
                class="flex flex-col justify-between gap-3 rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs sm:flex-row sm:items-center"
            >
                @csrf
                <div class="min-w-0">
                    <p class="text-[0.9rem] font-bold text-[#111827]">
                        {{ $u->name }}
                        @if ($isSelf)
                            <span class="ml-1 rounded-full bg-[#E6F4EC] px-2 py-0.5 text-[0.65rem] font-semibold text-[#005A30]">Anda</span>
                        @endif
                    </p>
                    <p class="font-mono-num truncate text-[0.75rem] text-[#6B7280]">{{ $u->email }}</p>
                    <p class="mt-1 text-[0.72rem] font-semibold text-[#6B7280]">Role: <span class="text-[#111827]">{{ $u->role_label }}</span></p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <select name="role" x-model="role" @disabled($isSelf) class="rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.78rem] font-semibold text-[#111827] disabled:opacity-50">
                        @foreach (\App\Enums\UserRole::cases() as $roleCase)
                            <option value="{{ $roleCase->value }}">{{ $roleCase->label() }}</option>
                        @endforeach
                    </select>
                    <select x-show="role === 'agency'" x-cloak name="agency_type" @disabled($isSelf) class="rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.78rem] font-semibold text-[#111827] disabled:opacity-50">
                        <option value="polisi" @selected($u->agency_type === 'polisi')>Kepolisian / Propam</option>
                        <option value="pemda" @selected($u->agency_type === 'pemda')>Pemda / Disdukcapil</option>
                        <option value="imigrasi" @selected($u->agency_type === 'imigrasi')>Ditjen Imigrasi</option>
                        <option value="ombudsman" @selected($u->agency_type === 'ombudsman')>Ombudsman RI</option>
                    </select>
                    <button type="submit" @disabled($isSelf) class="btn-gov px-3.5 py-2 text-[0.78rem] font-semibold disabled:cursor-not-allowed disabled:opacity-40">
                        Simpan Role
                    </button>
                </div>
            </form>
        @endforeach
    </section>
@endsection
