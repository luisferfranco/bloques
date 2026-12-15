<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OfferProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $offerProducts = [
            [
                'offer' => 'pagebuilder',
                'products' => ['pagebuilder'],
            ],
            [
                'offer' => 'crm',
                'products' => ['crm', 'pagebuilder'],
            ],
            [
                'offer' => 'domain',
                'products' => ['domain', 'pagebuilder'],
            ],
        ];

        foreach ($offerProducts as $offerProduct) {
            $offer = Offer::where('slug', $offerProduct['offer'])->first();
            if ($offer) {
                $offer->products()->sync(
                    Product::whereIn('slug', $offerProduct['products'])->pluck('id')->toArray()
                );
            }
        }
    }
}
