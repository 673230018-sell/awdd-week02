<?php
// 673230018
// นางสาว เบญจวรรณ ทองนุ่ม
// หมู่เรียน 28.5

declare(strict_types=1);

namespace App\Models;

use App\Concerns\HasNotes;
use App\Concerns\HasTimestamps;
use App\Contracts\Borrowable;
use App\Enums\EquipmentStatus;
use App\Exceptions\EquipmentUnavailableException;

abstract class Asset implements Borrowable
{
    use HasTimestamps;
    use HasNotes; 

    protected EquipmentStatus $status = EquipmentStatus::Available;

    public function __construct(
        public readonly string $code,
        public readonly string $name,
    ) {
        $this->touch();
    }

    public function label(): string
    {
        return "{$this->code} {$this->name}";
    }

    public function status(): EquipmentStatus
    {
        return $this->status;
    }

    public function isAvailable(): bool
    {
        return $this->status === EquipmentStatus::Available;
    }

    public function markBorrowed(): void
    {
        if (! $this->isAvailable()) {
            // ใช้ LogicException ก่อน หรือใช้ EquipmentUnavailableException ตาม HW05
            throw new EquipmentUnavailableException("{$this->label()} ไม่พร้อมให้ยืม");
        }

        $this->status = EquipmentStatus::Borrowed;
        $this->touch();
    }

    public function markReturned(): void
    {
        $this->status = EquipmentStatus::Available;
        $this->touch();
    }
}