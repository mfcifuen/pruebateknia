<?php

namespace App\Domain\Transactions\States;
use App\Models\Transaction;
use Exception;

class CompletedState implements TransactionState {
    public function process(Transaction $transaction): void {
        throw new Exception("Transacción ya completada.");
    }
}