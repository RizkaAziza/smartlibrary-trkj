<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalMembers = Member::count();
        $totalLoans = Loan::count();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalCategories',
            'totalMembers',
            'totalLoans'
        ));
    }
}
