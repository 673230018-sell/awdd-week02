<?php
//673230018
//นางสาว เบญจวรรณ ทองนุ่ม
//หมู่เรียน 28.5

declare(strict_types=1);

namespace App\Concerns;

trait HasNotes
{
    /** @var string[] */
    private array $notes = [];

    public function addNote(string $note): void
    {
        $this->notes[] = $note;
    }

    /** @return string[] */
    public function notes(): array
    {
        return $this->notes;
    }
}