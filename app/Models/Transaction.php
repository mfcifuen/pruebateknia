<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Transactions\States\{TransactionState, PendingState, CompletedState};

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = ['uuid', 'sender_id', 'receiver_id', 'amount', 'status'];

    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
    public function receiver() { return $this->belongsTo(User::class, 'receiver_id'); }

    // Factory Method del State Pattern
    public function state(): TransactionState {
        return match ($this->status) {
            'pending' => new PendingState(),
            'completed' => new CompletedState(),
            default => throw new \Exception("Estado inválido"),
        };
    }

    public function process(): void {
        $this->state()->process($this);
    }
}
