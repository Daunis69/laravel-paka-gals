<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // administrators (parole tiek automātiski šifrēta User modelī)
        User::create([
            'name' => 'Admin',
            'email' => 'admin@keo.lv',
            'password' => 'password',
        ]);

        $products = [
            ['KEO Lager', 'Lager', 4.5, 'Klasisks gaišais alus ar vieglu iesala garšu.', 'lager.png'],
            ['KEO Pilsner', 'Pilsner', 5.0, 'Rūgtāks alus ar izteiktu apiņu garšu.', 'pilsner.png'],
            ['KEO Radler', 'Radler', 2.0, 'Alus ar citronu limonādi. Atsvaidzinošs vasarā.', 'radler.png'],
            ['KEO Tumšais', 'Tumšais', 6.0, 'Tumšais alus ar karameles un grauzdēta iesala garšu.', 'tumsais.png'],
            ['KEO Bezalkoholiskais', 'Bezalkoholiskais', 0.0, 'Tā pati garša, bet bez alkohola.', 'bezalk.png'],
        ];

        foreach ($products as $p) {
            // nokopē parauga attēlu uz storage/app/public/products
            $image = 'products/' . $p[4];
            Storage::disk('public')->put($image, file_get_contents(database_path('seeders/images/' . $p[4])));

            Product::create([
                'name' => $p[0],
                'type' => $p[1],
                'alcohol' => $p[2],
                'description' => $p[3],
                'image' => $image,
            ]);
        }

        $batches = [
            [1, 'K-2026-001', '2026-10-02', 5000, 'gatavs'],
            [2, 'K-2026-002', '2026-10-15', 3000, 'gatavs'],
            [3, 'K-2026-003', '2026-11-01', 2500, 'gatavs'],
            [1, 'K-2026-004', '2026-11-10', 5000, 'pildīšana'],
            [4, 'K-2026-005', '2026-11-18', 1500, 'nogatavināšana'],
            [5, 'K-2026-006', '2026-11-25', 2000, 'nogatavināšana'],
            [2, 'K-2026-007', '2026-12-01', 3000, 'raudzēšana'],
            [1, 'K-2026-008', '2026-12-08', 5000, 'raudzēšana'],
            [3, 'K-2026-009', '2026-12-12', 2500, 'vārīšana'],
            [4, 'K-2026-010', '2026-12-14', 1500, 'vārīšana'],
        ];

        foreach ($batches as $b) {
            Batch::create([
                'product_id' => $b[0],
                'number' => $b[1],
                'produced_at' => $b[2],
                'liters' => $b[3],
                'status' => $b[4],
            ]);
        }
    }
}
