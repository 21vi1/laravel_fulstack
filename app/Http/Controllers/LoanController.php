<?php
namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index() {
        $loans = Loan::with(['member','book'])->get();
        return view('loans.index', compact('loans'));
    }

    public function create() {
        $members = Member::all();
        $books = Book::all();
        return view('loans.create', compact('members','books'));
    }

    public function store(Request $request) {
        $request->validate([
            'member_id'=>'required',
            'book_id'=>'required',
            'loan_date'=>'required|date',
            'return_date'=>'required|date'
        ]);
        Loan::create($request->all());
        return redirect()->route('loans.index')->with('success','Loan berhasil ditambahkan!');
    }

    public function edit(Loan $loan) {
        $members = Member::all();
        $books = Book::all();
        return view('loans.edit', compact('loan','members','books'));
    }

    public function update(Request $request, Loan $loan) {
        $request->validate([
            'member_id'=>'required',
            'book_id'=>'required',
            'loan_date'=>'required|date',
            'return_date'=>'required|date'
        ]);
        $loan->update($request->all());
        return redirect()->route('loans.index')->with('success','Loan berhasil diupdate!');
    }

    public function destroy(Loan $loan) {
        $loan->delete();
        return redirect()->route('loans.index')->with('success','Loan berhasil dihapus!');
    }
}
