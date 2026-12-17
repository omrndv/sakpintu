<div class="rounded-2xl border border-[#DCE7E1] bg-white p-3.5 text-left shadow-xl">
    <div class="flex items-center justify-between gap-2 border-b border-gray-100 pb-2">
        <p class="text-[0.8125rem] font-bold text-[#0F172A]">Legenda &amp; Metodologi Status</p>
        <span class="rounded-full bg-[#E8F5EF] px-2 py-0.5 text-[0.68rem] font-semibold text-[#0B5338]">Data Simulasi Terkurasi</span>
    </div>
    <ul class="mt-2.5 space-y-2.5 text-[0.78rem]">
        <li class="flex items-start gap-2.5">
            <x-bento-icon name="shield-check" size="xs" tone="emerald" class="mt-0.5" />
            <div>
                <p class="font-bold text-[#0B5338]">Hijau · Aman (90–100%)</p>
                <p class="text-[0.72rem] text-[#4B5563]">Mayoritas laporan terverifikasi sesuai tarif &amp; prosedur resmi.</p>
            </div>
        </li>
        <li class="flex items-start gap-2.5">
            <x-bento-icon name="clock" size="xs" tone="amber" class="mt-0.5" />
            <div>
                <p class="font-bold text-amber-800">Kuning · Waspada (70–89%)</p>
                <p class="text-[0.72rem] text-[#4B5563]">Ada catatan kendala antrean/calo; pastikan bayar lewat loket resmi.</p>
            </div>
        </li>
        <li class="flex items-start gap-2.5">
            <x-bento-icon name="shield-alert" size="xs" tone="coral" class="mt-0.5" />
            <div>
                <p class="font-bold text-red-700">Merah · Ada Laporan (40–69%)</p>
                <p class="text-[0.72rem] text-[#4B5563]">Terdapat laporan pungli terverifikasi moderasi. Simpan bukti tarif.</p>
            </div>
        </li>
        <li class="flex items-start gap-2.5">
            <x-bento-icon name="bell-alert" size="xs" tone="coral" class="mt-0.5" />
            <div>
                <p class="font-bold text-[#111827]">Hitam · Berisiko Tinggi (&lt;40%)</p>
                <p class="text-[0.72rem] text-[#4B5563]">Riwayat laporan berulang. Pertimbangkan loket MPP alternatif.</p>
            </div>
        </li>
    </ul>
    <p class="mt-3 rounded-xl bg-[#F5FAF7] p-2.5 text-[0.71rem] leading-relaxed text-[#4B5563]">
        Laporan warga baru <strong>tidak langsung</strong> mengubah skor publik sebelum diverifikasi moderator CS. Lokasi tanpa laporan berstatus <em>Belum Cukup Data</em> (bukan otomatis Aman).
    </p>
</div>
