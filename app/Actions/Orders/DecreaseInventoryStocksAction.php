<?php

namespace App\Actions\Orders;

use App\Models\Inventory;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class DecreaseInventoryStocksAction
{
    public function execute(array $items): Collection
    {
        $requestedBySku = collect($items)
            ->groupBy(fn (array $item): string => (string) $item['sku'])
            ->map(function (Collection $group): array {
                return [
                    'sku' => (string) $group->first()['sku'],
                    'requested' => (int) $group->sum(fn (array $item): int => (int) $item['quantity']),
                ];
            })
            ->values();

        return $requestedBySku->map(function (array $requestedItem): array {
            $inventory = Inventory::query()
                ->where('sku', $requestedItem['sku'])
                ->lockForUpdate()
                ->first();

            if (! $inventory) {
                throw ValidationException::withMessages([
                    'items' => "Inventory not found for SKU {$requestedItem['sku']}.",
                ]);
            }

            $requestedQty = $requestedItem['requested'];
            $beforeStock = (int) $inventory->stock;

            if ($beforeStock < $requestedQty) {
                throw ValidationException::withMessages([
                    'items' => "Insufficient stock for SKU {$requestedItem['sku']}. Available: {$beforeStock}, requested: {$requestedQty}.",
                ]);
            }

            $inventory->stock = $beforeStock - $requestedQty;
            $inventory->save();

            return [
                'sku' => $requestedItem['sku'],
                'before_stock' => $beforeStock,
                'decreased_by' => $requestedQty,
                'after_stock' => (int) $inventory->stock,
            ];
        });
    }
}
