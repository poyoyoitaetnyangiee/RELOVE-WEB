<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class FixProductImages extends Command
{
    protected $signature = 'products:fix-images';
    protected $description = 'Fix double-encoded JSON in products.images column';

    public function handle()
    {
        $products = Product::all();
        $fixed = 0;
        $skipped = 0;

        foreach ($products as $product) {
            $raw = $product->getRawOriginal('images');

            if (empty($raw)) {
                $skipped++;
                continue;
            }

            $decoded = json_decode($raw, true);

            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }

            if (is_array($decoded)) {
                $product->images = $decoded;
                $product->save();
                $this->info("Fixed product #{$product->id}: {$product->name}");
                $fixed++;
            } else {
                $this->warn("Skip product #{$product->id} - format tidak terbaca: {$raw}");
                $skipped++;
            }
        }

        $this->info("Selesai. Fixed: {$fixed}, Skipped: {$skipped}");
    }
}