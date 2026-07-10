<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Populates price_cost for existing products/variants (e.g. 60% of price_buy),
     * and backfills historical orderdetails with these costs to smooth report data.
     */
    public function up(): void
    {
        // 1. Update product_variants price_cost if it is 0 or NULL
        $variants = DB::table('product_variants')->get();
        foreach ($variants as $v) {
            $cost = (float)($v->price_cost ?? 0);
            if ($cost <= 0) {
                // Set default cost as 60% of price_buy, minimum 1000
                $newCost = max(1000.0, round((float)$v->price_buy * 0.6));
                DB::table('product_variants')
                    ->where('id', $v->id)
                    ->update(['price_cost' => $newCost]);
            }
        }

        // 2. Update products price_cost if it is 0 or NULL
        $products = DB::table('products')->get();
        foreach ($products as $p) {
            $cost = (float)($p->price_cost ?? 0);
            if ($cost <= 0) {
                // Set default cost as 60% of price_buy, minimum 1000
                $newCost = max(1000.0, round((float)$p->price_buy * 0.6));
                DB::table('products')
                    ->where('id', $p->id)
                    ->update(['price_cost' => $newCost]);
            }
        }

        // 3. Backfill orderdetail historical snapshot columns
        $orderDetails = DB::table('orderdetail')->get();
        foreach ($orderDetails as $od) {
            $hasCost = !is_null($od->cost_at_purchase) && (float)$od->cost_at_purchase > 0;
            if (!$hasCost) {
                $cost = 0.0;
                $buy = (float)$od->price;
                $sale = null;

                // Priority variant pricing
                if (!empty($od->variant_id)) {
                    $v = DB::table('product_variants')->where('id', $od->variant_id)->first();
                    if ($v) {
                        $cost = (float)($v->price_cost ?? 0);
                        $buy  = (float)($v->price_buy ?? $od->price);
                        $sale = ($v->price_sale > 0) ? (float)$v->price_sale : null;
                    }
                }

                // Fallback to product pricing
                if ($cost <= 0 && !empty($od->product_id)) {
                    $p = DB::table('products')->where('id', $od->product_id)->first();
                    if ($p) {
                        $cost = (float)($p->price_cost ?? 0);
                        $buy  = (float)$p->price_buy;
                        $sale = ($p->price_sale > 0) ? (float)$p->price_sale : null;
                    }
                }

                // Final fallback if product/variant not found
                if ($cost <= 0) {
                    $cost = round((float)$od->price * 0.6);
                }

                DB::table('orderdetail')
                    ->where('id', $od->id)
                    ->update([
                        'cost_at_purchase'       => $cost,
                        'price_at_purchase'      => $buy,
                        'sale_price_at_purchase' => $sale,
                        'final_price'            => $od->price, // Use actual paid price as final price
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback necessary for populated data, but we can reset the snapshot columns to NULL if desired
        DB::table('orderdetail')->update([
            'cost_at_purchase' => null,
            'price_at_purchase' => null,
            'sale_price_at_purchase' => null,
            'final_price' => null,
        ]);
    }
};
