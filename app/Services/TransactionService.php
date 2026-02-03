<?php

namespace App\Services;

use App\Models\{User, Transaction};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class TransactionService {
    public function transfer(User $sender, string $receiverEmail, float $amount): Transaction {
        if ($sender->email === $receiverEmail) throw new Exception("Error: Auto-transferencia no permitida.");

        return DB::transaction(function () use ($sender, $receiverEmail, $amount) {
            
            $lockedSender = User::where('id', $sender->id)->lockForUpdate()->first();
            $lockedReceiver = User::where('email', $receiverEmail)->lockForUpdate()->first();

            if ($lockedSender->balance < $amount) throw new Exception("Saldo insuficiente.");

            $dailyTotal = Transaction::where('sender_id', $lockedSender->id)
                ->whereDate('created_at', now())->where('status', 'completed')->sum('amount');

            if (($dailyTotal + $amount) > 5000) throw new Exception("Límite diario de $5.000 USD excedido.");

            $lockedSender->decrement('balance', $amount);
            $lockedReceiver->increment('balance', $amount);

            $tx = Transaction::create([
                'uuid' => (string) Str::uuid(),
                'sender_id' => $lockedSender->id,
                'receiver_id' => $lockedReceiver->id,
                'amount' => $amount,
                'status' => 'pending'
            ]);

            $tx->process(); 
            return $tx;
        });
    }
}