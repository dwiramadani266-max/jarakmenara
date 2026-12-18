<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Place;
use Illuminate\Support\Facades\Cache;

class FillPlacesSpecsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'places:fill-specs {--dry-run : Only show sample preview without updating database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate dummy data for jumlah_kaki (3, 4, 6) and jumlah_penyewa (1-5) for places where value is currently 0';

    /**
     * Generate weighted random jumlah_kaki (3: 40%, 4: 50%, 6: 10%)
     */
    private function generateJumlahKaki(): int
    {
        $rand = mt_rand(1, 100);
        if ($rand <= 40) return 3;      // 40%
        if ($rand <= 90) return 4;      // 50%
        return 6;                       // 10%
    }

    /**
     * Generate weighted random jumlah_penyewa (1: 35%, 2: 35%, 3: 20%, 4: 7%, 5: 3%)
     */
    private function generateJumlahPenyewa(): int
    {
        $rand = mt_rand(1, 100);
        if ($rand <= 35) return 1;      // 35%
        if ($rand <= 70) return 2;      // 35%
        if ($rand <= 90) return 3;      // 20%
        if ($rand <= 97) return 4;      // 7%
        return 5;                       // 3%
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $query = Place::where(function ($q) {
            $q->where('jumlah_kaki', 0)
              ->orWhereNull('jumlah_kaki')
              ->orWhere('jumlah_penyewa', 0)
              ->orWhereNull('jumlah_penyewa');
        });

        $count = $query->count();

        if ($count === 0) {
            $this->info('Tidak ada data menara dengan jumlah_kaki atau jumlah_penyewa bernilai 0.');
            return Command::SUCCESS;
        }

        $this->info("Ditemukan {$count} data menara yang memiliki nilai 0 pada jumlah_kaki / jumlah_penyewa.");

        if ($this->option('dry-run')) {
            $this->warn('Mode --dry-run aktif. Preview 10 sampel data:');
            $samples = $query->take(10)->get();
            $headers = ['ID', 'Provider', 'Kecamatan / Alamat', 'Kaki (Before -> After)', 'Penyewa (Before -> After)'];
            $rows = [];

            foreach ($samples as $s) {
                $newKaki = ($s->jumlah_kaki == 0) ? $this->generateJumlahKaki() : $s->jumlah_kaki;
                $newPenyewa = ($s->jumlah_penyewa == 0) ? $this->generateJumlahPenyewa() : $s->jumlah_penyewa;
                $rows[] = [
                    $s->id,
                    mb_strimwidth($s->provider, 0, 20, '...'),
                    mb_strimwidth(($s->kecamatan ? "Kec. {$s->kecamatan} - " : "") . $s->alamat, 0, 40, '...'),
                    "{$s->jumlah_kaki} -> {$newKaki}",
                    "{$s->jumlah_penyewa} -> {$newPenyewa}",
                ];
            }
            $this->table($headers, $rows);
            return Command::SUCCESS;
        }

        $updatedCount = 0;
        $places = $query->get();

        foreach ($places as $place) {
            $updated = false;
            if ($place->jumlah_kaki == 0 || is_null($place->jumlah_kaki)) {
                $place->jumlah_kaki = $this->generateJumlahKaki();
                $updated = true;
            }
            if ($place->jumlah_penyewa == 0 || is_null($place->jumlah_penyewa)) {
                $place->jumlah_penyewa = $this->generateJumlahPenyewa();
                $updated = true;
            }

            if ($updated) {
                $place->save();
                $updatedCount++;
            }
        }

        Cache::forget('statistik_home');

        $this->info("Berhasil memperbarui total {$updatedCount} baris data menara!");
        return Command::SUCCESS;
    }
}
