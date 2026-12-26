<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EquipmentCategory;

class Equipment extends Asset
{
    public function __construct(
        string $code,
        string $name,
        public readonly EquipmentCategory $category,
    ) {
        parent::__construct($code, $name);
    }
}