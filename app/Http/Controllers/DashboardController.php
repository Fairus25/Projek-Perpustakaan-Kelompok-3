<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTitles    = Book::count();
        $totalStock     = (int) Book::sum('stock');
        $totalMembers   = Member::count();
        $activeBorrowed = Borrowing::where('status', 'borrowed')->count();

        return view('dashboard', compact(
            'totalTitles',
            'totalStock',
            'totalMembers',
            'activeBorrowed'
        ));
    }
}