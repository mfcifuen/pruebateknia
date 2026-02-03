<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Services\TransactionService;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller {
    public function __construct(protected TransactionService $service) {}

    public function store(StoreTransactionRequest $request) {
        try {
            $tx = $this->service->transfer($request->user(), $request->receiver_email, $request->amount);
            return response()->json(['message' => 'Transferencia exitosa', 'data' => $tx], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function stats() {
        $stats = DB::table('transactions')
            ->join('users', 'transactions.sender_id', '=', 'users.id')
            ->select('users.name', DB::raw('SUM(amount) as total'), DB::raw('AVG(amount) as avg'))
            ->where('status', 'completed')
            ->groupBy('users.id', 'users.name')
            ->get();
        return response()->json(['data' => $stats]);
    }

    public function exportCsv() {
        return response()->streamDownload(function () {
            $h = fopen('php://output', 'w');
            fputcsv($h, ['UUID', 'Monto', 'Fecha'], ';');
            foreach (Transaction::cursor() as $t) {
                fputcsv($h, [$t->uuid, $t->amount, $t->created_at], ';');
            }
            fclose($h);
        }, 'reporte.csv');
    }
}