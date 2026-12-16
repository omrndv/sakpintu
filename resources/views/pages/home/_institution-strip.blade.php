{{-- INSTITUTIONAL COVERAGE STRIP (Real Official Institutional Logos Below Hero) --}}
@php
    $institutionsStrip = [
        [
            'name' => 'Kepolisian Negara RI',
            'sub' => 'SPKT · SKCK',
            'logo' => asset('images/institutions/polri.svg'),
            'alt' => 'Lambang Kepolisian Negara Republik Indonesia',
        ],
        [
            'name' => 'Korlantas Polri',
            'sub' => 'Satpas SIM · Samsat',
            'logo' => asset('images/institutions/korlantas.svg'),
            'alt' => 'Lambang Korlantas Polri',
        ],
        [
            'name' => 'Kemendagri · Dukcapil',
            'sub' => 'e-KTP · KK · Akta',
            'logo' => asset('images/institutions/kemendagri.svg'),
            'alt' => 'Lambang Kementerian Dalam Negeri RI',
        ],
        [
            'name' => 'Ditjen Imigrasi',
            'sub' => 'Paspor · M-Paspor',
            'logo' => asset('images/institutions/imigrasi.svg'),
            'alt' => 'Lambang Direktorat Jenderal Imigrasi RI',
        ],
        [
            'name' => 'KemenPANRB · MPP',
            'sub' => 'Mal Pelayanan Publik',
            'logo' => asset('images/institutions/panrb.svg'),
            'alt' => 'Lambang Kementerian PANRB RI',
        ],
        [
            'name' => 'Ombudsman RI',
            'sub' => 'Pengawasan Publik',
            'logo' => asset('images/institutions/ombudsman.svg'),
            'alt' => 'Logo Ombudsman Republik Indonesia',
        ],
    ];
@endphp

<section aria-label="Cakupan panduan instansi layanan publik" class="border-b border-[#142B24]/[0.08] bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <p class="text-center text-[0.75rem] font-semibold tracking-[0.1em] text-[#5E756D] uppercase">
            Cakupan Panduan Instansi &amp; Rujukan Resmi
        </p>

        <div class="mt-10 grid grid-cols-2 gap-x-8 gap-y-10 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($institutionsStrip as $inst)
                <div class="group flex flex-col items-center text-center gap-3">
                    <img
                        src="{{ $inst['logo'] }}"
                        alt="{{ $inst['alt'] }}"
                        loading="lazy"
                        class="h-11 w-11 shrink-0 object-contain opacity-90 grayscale-[20%] transition-all duration-200 group-hover:opacity-100 group-hover:grayscale-0"
                    >
                    <div>
                        <p class="text-[0.8125rem] font-semibold tracking-tight text-[#142B24] transition-colors group-hover:text-[#073D30]">
                            {{ $inst['name'] }}
                        </p>
                        <p class="mt-0.5 text-[0.7rem] text-[#5E756D]">
                            {{ $inst['sub'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
