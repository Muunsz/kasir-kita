<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::paginate(20);
        return view('kasir.members.index', compact('members'));
    }

    public function create()
    {
        return view('kasir.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_member' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20'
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

        $member = Member::create($validated);

        if ($request->expectsJson()) {
            return response()->json($member, 201);
        }

        return redirect()->route('kasir.member.index')->with('success', 'Member berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        return view('kasir.members.show', compact('member'));
    }
}
