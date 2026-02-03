<?php

namespace App\Domain\Transactions\States;

use App\Models\Transaction;

interface TransactionState
{
    public function process(Transaction $transaction): void;
}
