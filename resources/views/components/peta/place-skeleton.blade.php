@props(['count' => 3])

<div class="space-y-2.5" role="status" aria-label="Memuat daftar instansi...">
    @for ($i = 0; $i < $count; $i++)
        <div class="flex animate-pulse motion-reduce:animate-none items-center gap-3 rounded-2xl border border-[#DCE7E1] bg-white p-3">
            <div class="h-16 w-20 shrink-0 rounded-xl bg-[#E8F1EC]"></div>
            <div class="min-w-0 flex-1 space-y-2">
                <div class="h-3.5 w-3/4 rounded-md bg-[#E8F1EC]"></div>
                <div class="h-3 w-1/2 rounded-md bg-[#F0F6F3]"></div>
                <div class="flex gap-2">
                    <div class="h-4 w-16 rounded-full bg-[#E8F1EC]"></div>
                    <div class="h-4 w-24 rounded-full bg-[#F0F6F3]"></div>
                </div>
            </div>
        </div>
    @endfor
</div>
