<?php
// 673230018
//นางสาว เบญจวรรณ ทองนุ่ม
//หมู่เรียน 28.5

declare(strict_types=1);

namespace App\Enums;

enum EquipmentCategory: string
{
    case Camera = 'camera';
    case Audio = 'audio';
    case Visual = 'visual';
    case Computer = 'computer';

    public function label(): string
    {
        return match ($this) {
            self::Camera => 'กล้องและอุปกรณ์ถ่ายภาพ',
            self::Audio => 'เครื่องเสียง',
            self::Visual => 'โสตทัศนูปกรณ์',
            self::Computer => 'คอมพิวเตอร์และไอที',
        };
    }
}