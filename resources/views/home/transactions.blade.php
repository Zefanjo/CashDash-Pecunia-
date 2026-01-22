<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CashDash</title>
    <link rel="icon" type="image/x-icon" href="/images/cashdash.svg">
    @vite(['resources/css/app.css', 'resources/js/script.js'])
</head>
<body>
<div class="basePage">
    <div id="topBar">
        <a class="buttonLinks" href="/home"><img id="logo" src="/images/cashdash.svg" alt="logo"></a>
        <div id="flex">
            <a class="buttonLinks" href="/settings">
                <div class="buttons">
                    Settings
                </div>
            </a>
            <a class="buttonLinks" href="/transaction">
                <div class="activebuttons">
                    Transactions
                </div>
            </a>
            <h2 id="homeplaceholdertext"><a class="buttonLinks" href="/home">Home</a></h2>
            <a class="buttonLinks" href="/expenses">
                <div class="buttons">
                    Expenses
                </div>
            </a>
            <a class="buttonLinks" href="/">
                <div class="buttons">
                    Log Out
                </div>
            </a>
        </div>
    </div>
    <div id="homeText">
        Welcome {{ auth()->user()->name }}, these are your unpaid transactions:
    </div>
<form method="POST" class="addtransaction" action="{{route('transaction.store')}}">
    @csrf
    <p class="addtransaction">New transaction</p>
    <label for="transaction_amount">amount:</label>
    <input type="number" placeholder="Amount" id="transaction_amount" name="transaction_amount" required>
    <label for="transaction_name">transaction name:</label>
    <input type="text" placeholder="transaction name" id="transaction_name" name="transaction_name" required maxlength="20">
    <label for="transaction_date">transaction date:</label>
    <input type="date" placeholder="transaction date" id="transaction_date" name="transaction_date" required>
    <button type="submit" value="Save transaction" id="transaction-submit">Save</button>
</form>

    {!! $transactions->links() !!}
    <div id="transactionsDisplay">
        @foreach ($transactions as $transaction)

            <form method="POST" action="{{ route('transaction.update', $transaction) }}">
                @csrf
                @method('PUT')
            <div class="transaction-list">
                <li>Name: {{ $transaction['transaction_name'] }}, amount: {{ $transaction['amount'] }}, date: {{ $transaction['transaction_date'] }}

                    <label>
                        <input type="checkbox" required>
                    </label>
                    <button type="submit" value="Transaction paid" class="paid-button">Mark as paid</button>

                </li>
            </div>


            </form>
        @endforeach
    </div>


</div>
</body>
</html>
