@php
    $enabled = \App\Models\SystemSetting::getValue('announcement_enabled', '0') === '1';
    $text = trim((string) \App\Models\SystemSetting::getValue('announcement_text', ''));
    $level = (string) \App\Models\SystemSetting::getValue('announcement_level', 'info');
    $barClass = match ($level) {
        'urgent' => 'bg-[#B42318] text-white',
        'warning' => 'bg-amber-500 text-[#111827]',
        default => 'bg-[#0B5338] text-white',
    };
@endphp

@if ($enabled && $text !== '')
    <div role="status" class="no-print relative z-40 w-full px-4 py-2 text-center text-[0.76rem] font-bold tracking-tight {{ $barClass }}">
        <div class="mx-auto flex max-w-6xl items-center justify-center gap-2">
            <span class="inline-block h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-85"></span>
            <span>{{ $text }}</span>
        </div>
    </div>
@endif
