<?php
// 673230018
//นางสาว เบญจวรรณ ทองนุ่ม
//หมู่เรียน 28.5

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;

class LoanRegistry
{
    /** @var Loan[] */
    private array $loans = [];

    public function add(Loan $loan): void
    {
        $this->loans[] = $loan;
    }

    public function count(): int
    {
        return count($this->loans);
    }

    /** @return Loan[] */
    public function overdue(DateTimeImmutable $today): array
    {
        return array_values(array_filter(
            $this->loans,
            fn (Loan $loan): bool => $loan->isOverdue($today)
        ));
    }
}