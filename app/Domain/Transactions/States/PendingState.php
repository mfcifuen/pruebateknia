<?php

namespace App\Domain\Transactions\States;
use App\Models\Transaction;

class PendingState implements TransactionState {
    public function process(Transaction $transaction): void {
        $transaction->status = 'completed';
        $transaction->save();
    }
}