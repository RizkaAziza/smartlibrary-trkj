<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ReturnBook;

class ReturnHistoryController extends Controller
{
    public function index()
    {
        $returns = ReturnBook::with([
            'loan.book',
            'loan.member'
        ])
            ->latest('return_date')
            ->paginate(10);

        return view('staff.returns.history', compact('returns'));
    }
}
