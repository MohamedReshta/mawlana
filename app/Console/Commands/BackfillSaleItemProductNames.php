<?php

namespace App\Console\Commands;

use App\Models\SaleItem;
use Illuminate\Console\Command;

class BackfillSaleItemProductNames extends Command
{
    protected $signature = 'sales:backfill-product-names';
    protected $description = 'Backfill product names for existing sale items';

    public function handle()
    {
        $saleItems = SaleItem::whereNull('product_name')->get();
        
        if ($saleItems->isEmpty()) {
            $this->info('No sale items need backfilling.');
            return;
        }

        $updated = 0;
        foreach ($saleItems as $item) {
            if ($item->product) {
                $item->update(['product_name' => $item->product->name]);
                $updated++;
            }
        }

        $this->info("Updated {$updated} sale items with product names.");
    }
}
