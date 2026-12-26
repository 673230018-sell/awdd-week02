<?php
// 673230018
//นางสาว เบญจวรรณ ทองนุ่ม
//หมู่เรียน 28.5

declare(strict_types=1);

namespace App\Models;

class Room extends Asset
{
    public function __construct(
        string $code,
        string $name,
        public readonly int $capacity,
    ) {
        parent::__construct($code, $name);
    }
}