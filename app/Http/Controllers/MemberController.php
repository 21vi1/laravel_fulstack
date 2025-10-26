<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Menampilkan semua data member di tampilan web
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('members.create');
    }

    // Menyimpan data baru ke database
    public function store(Request $request)
    {
        Member::create($request->all());
        return redirect()->route('members.index')->with('success', 'Data member berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // Memperbarui data
    public function update(Request $request, Member $member)
    {
        $member->update($request->all());
        return redirect()->route('members.index')->with('success', 'Data member berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Data member berhasil dihapus.');
    }
}
