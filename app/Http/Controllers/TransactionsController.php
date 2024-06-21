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
        $transactions = Transactions::where("user_id", auth()->user()->id)->get()->sortBy('transaction_date');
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
     * Show the form for editing the specified resource.
     */
    public function edit(Transactions $transaction)
    {
        $expense['name'] = $transaction->transaction_name;
        $expense['amount'] = $transaction->amount;
        $expense['paid_at'] = Date::now();
        $expense = new Expenses($expense);
        $expense->save();
        $transaction->delete();
        $expenses = Expenses::all();
        return view('home.expenses', ['expenses' => $expenses]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transactions $transactions)
    {
        echo $request->name;
        $transactions->paid_at=$request->paid_at;
        $transactions->save();
        return redirect()->route('expenses');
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
