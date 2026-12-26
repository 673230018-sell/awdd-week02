<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Enums\EquipmentCategory;
use App\Exceptions\EquipmentUnavailableException;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\LoanRegistry;
use App\Models\Room;

$camera = new Equipment('EQ-001', 'กล้อง DSLR', EquipmentCategory::Camera);
echo "[HW01] {$camera->label()} หมวด: {$camera->category->label()}" . PHP_EOL;

$loan = new Loan(
    item: $camera,
    studentId: '673230018',
    borrowedAt: new DateTimeImmutable('2026-11-23'),
    dueAt: new DateTimeImmutable('2026-11-26'),
);

$room = new Room('LAB-401', 'ห้องปฏิบัติการคอมพิวเตอร์ 1', 40);
$roomLoan = new Loan(
    item: $room,
    studentId: '673230018',
    borrowedAt: new DateTimeImmutable('2026-11-23'),
    dueAt: new DateTimeImmutable('2026-11-24'),
);
echo "[HW02] ยืมห้อง: {$room->label()} (จุ {$room->capacity} คน) สถานะ: {$room->status()->label()}" . PHP_EOL;

$camera->addNote('แบตเตอรี่ 2 ก้อน พร้อมสายชาร์จ');
$camera->addNote('เลนส์ไม่มีรอยขีดข่วน');
echo "[HW03] บันทึกอุปกรณ์:" . PHP_EOL;
foreach ($camera->notes() as $note) {
    echo " - {$note}" . PHP_EOL;
}

$registry = new LoanRegistry();
$registry->add($loan);
$registry->add($roomLoan);
$today = new DateTimeImmutable('2026-11-28');
$overdue = $registry->overdue($today);
echo "[HW04] รายการยืมทั้งหมด: {$registry->count()} รายการ | เกินกำหนด: " . count($overdue) . " รายการ" . PHP_EOL;

try {
    new Loan($camera, '660000002', new DateTimeImmutable('2026-11-24'), new DateTimeImmutable('2026-11-27'));
} catch (EquipmentUnavailableException $e) {
    echo "[HW05] ยืมซ้ำไม่ได้ : {$e->getMessage()}" . PHP_EOL;
}