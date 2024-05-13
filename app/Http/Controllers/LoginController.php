<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Login;
use App\Http\Requests\StoreLoginRequest;
use App\Http\Requests\UpdateLoginRequest;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $login = Login::all();
        return view('loginPages.login', ['login' => $login]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('loginPages.account', [
        'account' => Login::all()
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoginRequest $request)
    {
        $data = $request->validated();
        $data['username'] ='username';
        $data['active'] =1;
        $data['email'] ='email';
        $data['password'] ='password';
        $login = new Login($data);

        $login->save();

        return redirect()->route('login.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Login $login)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Login $login)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoginRequest $request, Login $login)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Login $login)
    {
        //
    }
}
