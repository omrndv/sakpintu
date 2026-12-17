<?php

namespace App\Console\Commands;

use App\Models\PublicOffice;
use App\Services\WikimediaCommonsPhotoService;
use Illuminate\Console\Command;

class SyncWikimediaPhotosCommand extends Command
{
    protected $signature = 'sakpintu:sync-wikimedia-photos
        {--city= : Batasi sinkronisasi ke satu kota (misal: Semarang atau Purwokerto)}
        {--force : Timpa foto Wikimedia yang sudah tersimpan}
        {--export= : Tulis hasil map slug => metadata ke file PHP seeder cache}';

    protected $description = 'Sinkronisasi foto asli gedung instansi publik Indonesia berlisensi terbuka (CC-BY/CC-BY-SA) dari Wikimedia Commons.';

    public function handle(WikimediaCommonsPhotoService $wikimedia): int
    {
        $query = PublicOffice::query()->orderBy('city')->orderBy('id');

        if ($city = trim((string) $this->option('city'))) {
            $query->where('city', $city);
        }

        $offices = $query->get();
        if ($offices->isEmpty()) {
            $this->warn('Tidak ada instansi ditemukan untuk filter tersebut.');

            return self::SUCCESS;
        }

        $force = (bool) $this->option('force');
        $targetOffices = $offices->filter(fn (PublicOffice $o) => $force || empty($o->photo_url) || $o->photo_source !== 'wikimedia_commons')->values();
        $skipped = $offices->count() - $targetOffices->count();

        $this->info("Memindai foto asli Wikimedia Commons untuk {$targetOffices->count()} instansi (dilewati: {$skipped})...");

        $matched = 0;
        $fallback = 0;

        if ($targetOffices->isNotEmpty()) {
            $batchResults = $wikimedia->findPhotosInBatch($targetOffices);

            foreach ($batchResults as $row) {
                /** @var PublicOffice $office */
                $office = $row['office'];
                $found = $row['match'];

                if ($found !== null) {
                    $office->forceFill([
                        'photo_url' => $found['photo_url'],
                        'photo_source' => $found['photo_source'],
                        'photo_attribution' => $found['photo_attribution'],
                        'photo_license' => $found['photo_license'],
                        'photo_source_url' => $found['photo_source_url'],
                    ])->save();

                    $matched++;
                    $this->line("  <fg=green>✓</> [{$office->city}] {$office->name} → {$found['file_title']} ({$found['photo_license']})");
                } else {
                    $fallback++;
                    $this->line("  <fg=yellow>·</> [{$office->city}] {$office->name} → fallback ilustrasi lokal");
                }
            }
        }

        $this->newLine();
        $this->info("Selesai: {$matched} foto asli Wikimedia tersinkron, {$skipped} sudah ada, {$fallback} tetap pakai fallback lokal.");

        if ($exportPath = trim((string) $this->option('export'))) {
            $map = [];
            PublicOffice::query()
                ->where('photo_source', 'wikimedia_commons')
                ->whereNotNull('photo_url')
                ->orderBy('slug')
                ->get()
                ->each(function (PublicOffice $o) use (&$map) {
                    $map[$o->slug] = [
                        'photo_url' => $o->photo_url,
                        'photo_source' => $o->photo_source,
                        'photo_attribution' => $o->photo_attribution,
                        'photo_license' => $o->photo_license,
                        'photo_source_url' => $o->photo_source_url,
                    ];
                });

            $fullPath = str_starts_with($exportPath, base_path()) ? $exportPath : base_path($exportPath);
            @mkdir(dirname($fullPath), 0775, true);
            $exportCode = "<?php\n\n// Auto-generated open-licensed Wikimedia Commons photo map (CC BY / CC BY-SA / CC0)\nreturn ".var_export($map, true).";\n";
            file_put_contents($fullPath, $exportCode);
            $this->info('Peta foto Wikimedia diekspor ke: '.$fullPath.' ('.count($map).' entri)');
        }

        return self::SUCCESS;
    }
}
