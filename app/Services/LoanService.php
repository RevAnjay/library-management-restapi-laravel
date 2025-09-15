<?php

namespace App\Services;

use App\Repositories\LoanRepositoryInterface;
use Carbon\Carbon;

class LoanService
{
    public function __construct(private LoanRepositoryInterface $loanRepo) {}

    public function create($userId, $bookId)
    {
        return $this->loanRepo->create([
            'user_id' => $userId,
            'book_id' => $bookId,
            'due_date' => Carbon::now()->addUTCDays(7),
        ]);
    }
}
