<?php
namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Book;
use App\Models\Loan;

class DashboardController extends Controller {
    public function index() {
        $memberCount = Member::count();
        $authorCount = Author::count();
        $publisherCount = Publisher::count();
        $bookCount = Book::count();
        $loanCount = Loan::count();
        return view('dashboard', compact('memberCount','authorCount','publisherCount','bookCount','loanCount'));
    }
}
