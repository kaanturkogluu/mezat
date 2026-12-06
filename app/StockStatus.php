<?php

namespace App;

enum StockStatus: string
{
    case InStock = 'in_stock';
    case Reserved = 'reserved';
    case OutOfStock = 'out_of_stock';

    public function label(): string
    {
        return match ($this) {
            self::InStock => 'Stokta',
            self::Reserved => 'Rezerve',
            self::OutOfStock => 'Tükendi',
        };
    }

    public function badgeModifier(): string
    {
        return match ($this) {
            self::InStock => 'in-stock',
            self::Reserved => 'reserved',
            self::OutOfStock => 'out-of-stock',
        };
    }

    public function isAvailable(): bool
    {
        return $this === self::InStock;
    }
}
