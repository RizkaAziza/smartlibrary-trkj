<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:50', 'unique:members,nim'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:members,email',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'jurusan' => ['required', 'string', 'max:255'],
            'prodi' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'semester' => ['required', 'integer', 'between:1,8'],
        ]);

        DB::transaction(function () use ($validated) {
            // Membuat kode anggota otomatis berdasarkan nomor terbesar.
            $lastMember = Member::where('member_code', 'like', 'AC%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $lastNumber = $lastMember
                ? (int) substr($lastMember->member_code, 2)
                : 0;

            $memberCode = 'AC' . str_pad(
                $lastNumber + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            $member = Member::create([
                'member_code' => $memberCode,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'nim' => $validated['nim'],
                'jurusan' => $validated['jurusan'],
                'prodi' => $validated['prodi'],
                'kelas' => $validated['kelas'],
                'semester' => $validated['semester'],
                'join_date' => now()->toDateString(),
                'status' => 'active',
            ]);

            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'member',
                'member_id' => $member->id,
            ]);
        });

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan login menggunakan akun yang sudah dibuat.');
    }
}
