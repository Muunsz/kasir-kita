<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::paginate(15);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_member' => 'required|string',
            'no_telepon' => 'nullable|string'
        ]);

        // Generate unique nomor_member by extracting max number and incrementing
        $lastMember = Member::withTrashed()->latest('id')->first();
        $nextNumber = 1;
        
        if ($lastMember && $lastMember->nomor_member) {
            preg_match('/(\d+)$/', $lastMember->nomor_member, $matches);
            if (!empty($matches[1])) {
                $nextNumber = (int)$matches[1] + 1;
            }
        }
        
        $validated['nomor_member'] = 'MBR-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        Member::create($validated);
        return redirect()->route('admin.members.index')->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama_member' => 'required|string',
            'no_telepon' => 'nullable|string'
        ]);

        $member->update($validated);
        return redirect()->route('admin.members.index')->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member berhasil dihapus.');
    }
}
