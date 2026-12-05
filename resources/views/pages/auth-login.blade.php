@extends('layouts.app')

@section('title', 'Masuk Portal Warga & Admin — SAKPINTU')

@section('content')
    <div class="mx-auto max-w-lg px-4 py-4 sm:py-12">
        <div x-data="{ mode: 'login' }" class="rounded-2xl border border-black/[0.08] bg-white p-4.5 shadow-sm sm:rounded-3xl sm:p-8">
            <div class="text-center">
                <x-bento-icon name="user" size="lg" animate="float" class="mx-auto" />
                <h1 class="mt-2.5 text-[1.25rem] font-bold tracking-[-0.02em] text-[#111827] sm:mt-3 sm:text-[1.35rem]">Masuk ke SAKPINTU</h1>
                <p class="mt-1 text-[0.78rem] text-[#6B7280] sm:text-[0.82rem]">
                    Pilih peran demo atau masuk dengan email terdaftar.
                </p>
            </div>

            @if (app()->isLocal() || config('app.debug') || filter_var(env('SAKPINTU_DEMO_LOGIN', false), FILTER_VALIDATE_BOOLEAN))
                <!-- 1-Click Multi-Role Demo Access (Local/Debug Environment Only) -->
                <div class="mt-4 space-y-2 sm:mt-5">
                    <form action="{{ route('login.demo') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" value="citizen">
                        <input type="hidden" name="redirect" value="{{ request()->query('redirect', route('portal.warga')) }}">
                        <button type="submit" data-ai-guide="auth-demo-warga" class="btn-lime flex w-full items-center justify-center gap-2 px-4 py-2.5 text-[0.84rem]">
                            <i data-lucide="user" class="h-4 w-4 shrink-0"></i>
                            <span class="whitespace-nowrap">Masuk sebagai Warga</span>
                        </button>
                    </form>

                    <div class="grid grid-cols-2 gap-2 pt-0.5">
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="cs">
                            <button type="submit" class="w-full rounded-xl border border-black/12 bg-[#F3F2F1] px-2.5 py-2 text-[0.76rem] font-bold text-[#111827] hover:border-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                CS / Moderator
                            </button>
                        </form>
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="polisi">
                            <button type="submit" class="w-full rounded-xl border border-black/12 bg-[#F3F2F1] px-2.5 py-2 text-[0.76rem] font-bold text-[#111827] hover:border-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                Polisi / Propam
                            </button>
                        </form>
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="pemda">
                            <button type="submit" class="w-full rounded-xl border border-black/12 bg-[#F3F2F1] px-2.5 py-2 text-[0.76rem] font-bold text-[#111827] hover:border-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                Pemda / Dukcapil
                            </button>
                        </form>
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="super_admin">
                            <button type="submit" class="w-full rounded-xl bg-[#111827] px-2.5 py-2 text-[0.76rem] font-bold text-white hover:bg-black/85">
                                Super Admin
                            </button>
                        </form>
                    </div>
                </div>

                <div class="my-3.5 flex items-center gap-3 text-[0.7rem] text-[#94A3B8] sm:my-5 sm:text-[0.72rem]">
                    <span class="h-px flex-1 bg-black/10"></span>
                    <span>atau masuk dengan email</span>
                    <span class="h-px flex-1 bg-black/10"></span>
                </div>
            @endif

            <div class="mb-3 grid grid-cols-2 gap-1 rounded-xl bg-[#F3F2F1] p-1 sm:mb-4">
                <button type="button" @click="mode = 'login'" :class="mode === 'login' ? 'bg-white text-[#111827] font-bold shadow-2xs' : 'text-[#6B7280]'" class="rounded-lg py-1.5 text-[0.8rem]">Masuk</button>
                <button type="button" @click="mode = 'register'" :class="mode === 'register' ? 'bg-white text-[#111827] font-bold shadow-2xs' : 'text-[#6B7280]'" class="rounded-lg py-1.5 text-[0.8rem]">Daftar Warga</button>
            </div>

            @if ($errors->any())
                <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-[0.78rem] text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form x-show="mode === 'login'" data-ai-guide="auth-email-form" action="{{ route('login.submit') }}" method="POST" class="space-y-2.5 sm:space-y-3.5">
                @csrf
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="warga@sakpintu.id" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="••••••••" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#111827] py-2.5 text-[0.875rem] font-semibold text-white hover:bg-black/85">
                    Masuk Sekarang
                </button>
            </form>

            <form x-show="mode === 'register'" x-cloak action="{{ route('register.submit') }}" method="POST" class="space-y-2.5 sm:space-y-3.5">
                @csrf
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Budi Santoso" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Email</label>
                    <input type="email" name="email" required placeholder="nama@email.com" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Kata Sandi (min. 6 karakter)</label>
                    <input type="password" name="password" required minlength="6" placeholder="••••••••" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#111827] py-2.5 text-[0.875rem] font-semibold text-white hover:bg-black/85">
                    Buat Akun Warga
                </button>
            </form>
        </div>
    </div>
@endsection
