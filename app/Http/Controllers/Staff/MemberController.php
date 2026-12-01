<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $members = Member::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('member_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('staff.members.index', compact('members', 'search'));
    }

    public function create()
    {
        return view('staff.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => [
                'required', 'string', 'max:255',
                'unique:members,member_code',
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                'unique:members,email',
                'unique:users,email',
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'join_date' => ['required', 'date'],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {
            $member = Member::create([
                'member_code' => $validated['member_code'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'join_date' => $validated['join_date'],
                'status' => $validated['status'],
            ]);

            User::create([
                'name' => $member->name,
                'email' => $member->email,
                'password' => $validated['password'],
                'role' => 'member',
                'member_id' => $member->id,
            ]);
        });

        return redirect()->route('staff.members.index')
            ->with('success', 'Anggota dan akun login berhasil dibuat.');
    }

    public function edit(Member $member)
    {
        return view('staff.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_code' => [
                'required', 'string', 'max:255',
                Rule::unique('members', 'member_code')->ignore($member->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('members', 'email')->ignore($member->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'join_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $member->update($validated);

        return redirect()->route('staff.members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->exists()) {
            return back()->with(
                'error',
                'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.'
            );
        }

        DB::transaction(function () use ($member) {
            User::where('member_id', $member->id)->delete();
            $member->delete();
        });

        return redirect()->route('staff.members.index')
            ->with('success', 'Anggota dan akun login berhasil dihapus.');
    }
}
