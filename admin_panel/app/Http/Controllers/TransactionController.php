<?php

namespace App\Http\Controllers;

use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends ApiController
{
    public function index(){

        $transactions  = Transaction::latest()->paginate(5);

        return $this->successResponse([
            'transactions' => TransactionResource::collection($transactions),
            'links' => TransactionResource::collection($transactions)->response()->getData()->links,
            'meta' => TransactionResource::collection($transactions)->response()->getData()->meta
        ]);
        }



    public function chart()
    {
        $successTransactions = Transaction::getData(month: 12, status: 1);
        $successTransactionsChart = $this->chartData($successTransactions, 12);
        return $this->successResponse($successTransactionsChart);
    }


    public function chartData($transactions, $month)
    {
        $monthName = $transactions->map(function ($transaction) {
            return verta($transaction->created_at)->format('%B %Y');
        });

        $amount = $transactions->map(function ($transaction) {
            return $transaction->amount;
        });

        foreach ($monthName as $i => $v) {
            if (!isset($result[$v])) {
                $result[$v] = 0;
            }
            $result[$v] += $amount[$i];
        }

        if (count($result) != $month) {
            for ($i = 0; $i < $month; $i++) {
                $monthName = verta()->subMonths($i)->format('%B %Y');
                $shamsiMonths[$monthName] = 0;
            }
            $data = array_merge($shamsiMonths, $result);

            $finalResult = [];
            foreach ($data as $month => $val) {
                array_push($finalResult, ['month' => $month, 'value' => $val]);
            }
            return $finalResult;
        }

        $finalResult = [];
        foreach ($result as $month => $val) {
            array_push($finalResult, ['month' => $month, 'value' => $val]);
        }

        return $finalResult;
    }


}
