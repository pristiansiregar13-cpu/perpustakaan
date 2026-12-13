<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    private function rules($id = null)
    {
        return [
            'no_anggota' => 'required|unique:members,no_anggota,' . $id,
            'nama' => 'required',
            'telepon' => 'nullable',
        ];
    }

    public function index()
    {
        $members = Member::latest()->get();
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        Member::create($request->validate($this->rules()));
        return redirect()->route('members.index')->with('success', 'Anggota ditambahkan');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($request->validate($this->rules($member->id)));
        return redirect()->route('members.index')->with('success', 'Anggota diperbarui');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Anggota dihapus');
    }
}