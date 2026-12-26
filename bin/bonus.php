<?php

// 673230018
//นางสาว เบญจวรรณ ทองนุ่ม
//หมู่เรียน 28.5

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Enums\EquipmentCategory;
use App\Models\Equipment;

$mic = new Equipment('EQ-009', 'ไมโครโฟน', EquipmentCategory::Audio);

try {
    $mic->code = 'HACKED';
} catch (Error $e) {
    echo '[A] ' . $e->getMessage() . PHP_EOL;
}

try {
    new Equipment(101, 'ลำโพง', EquipmentCategory::Audio);
} catch (TypeError $e) {
    echo '[B] ' . $e->getMessage() . PHP_EOL;
}