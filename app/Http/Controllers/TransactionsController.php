<?php

namespace App\Http\Controllers;

use App\Models\Expenses;
use App\Models\Transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use function Laravel\Prompts\alert;

class TransactionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transactions::where("user_id", auth()->id())->orderBy('transaction_date', 'ASC')->paginate(20);
        return view('home.transactions', ['transactions' => $transactions]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.createTransaction', [
            'transactions' => Transactions::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $transaction = $request->validate([
            'transaction_name' => 'string|required|max:20'
        ]);
        $transaction['amount'] = $request->transaction_amount;
        $transaction['transaction_name'] = $request->transaction_name;
        $transaction['transaction_date'] = $request->transaction_date;
        $transaction['user_id'] = auth()->id();
        $transaction = new Transactions($transaction);
        $transaction->save();
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Transactions $transactions)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transactions $transaction)
    {
        if ($transaction->user_id != auth()->id()) {
            return false;
        }

        $expense = new Expenses([
            'name' => $transaction->transaction_name,
            'amount' => $transaction->amount,
            'paid_at' => Date::now(),
        ]);
        $expense->save();
        $transaction->delete();

        return redirect()->route('expenses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transactions $transaction)
    {
        $transaction->delete();

        return back();
    }

    public function toPaid(Request $request, Transactions $transaction){

    }
}
