<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $user = auth()->user();
        if ($user->hasRole('staff')) {
            return redirect()->route('transaction-submission.create');
        } else if ($user->hasRole(['supervisor', 'manager', 'direktur'])) {
            return redirect()->route('approvals.index');
        } else if ($user->hasRole('finance')) {
            return redirect()->route('transaction-submission.waiting-payment');
        }
    }
}
