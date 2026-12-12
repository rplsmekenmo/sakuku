<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
        ]);

        $email = strtolower(trim($validated['email']));
        $expectedDomain = $user->role === 'admin' ? 'sakuku.com' : 'gmail.com';
        $actualDomain = substr(strrchr($email, '@') ?: '', 1);

        if ($actualDomain !== $expectedDomain) {
            return back()
                ->withErrors([
                    'email' => "Email untuk akun {$user->role} harus menggunakan domain @{$expectedDomain}.",
                ])
                ->withInput();
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $email,
        ]);

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function activate(User $user)
    {
        abort_unless($user->role === 'user', 403);

        $user->is_active = true;
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil diaktifkan.');
    }

    public function deactivate(User $user)
    {
        abort_unless($user->role === 'user', 403);

        abort_if($user->id === Auth::id(), 403);

        $user->is_active = false;
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil dinonaktifkan.');
    }

    public function destroy(User $user)
    {
        // Hanya akun User yang boleh dihapus
        abort_unless($user->role === 'user', 403);

        // Mencegah Admin menghapus akun sendiri
        abort_if($user->id === Auth::id(), 403);

        // Periksa apakah wallet pengguna digunakan transaksi pengguna lain
        $hasExternalTransactions = DB::table('transactions')
            ->where('user_id', '!=', $user->id)
            ->where(function ($query) use ($user) {
                $query->whereIn('wallet_id', function ($subquery) use ($user) {
                    $subquery->select('id')
                        ->from('wallets')
                        ->where('user_id', $user->id);
                })
                    ->orWhereIn('destination_wallet_id', function ($subquery) use ($user) {
                        $subquery->select('id')
                            ->from('wallets')
                            ->where('user_id', $user->id);
                    });
            })
            ->exists();

        if ($hasExternalTransactions) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena wallet-nya digunakan dalam transaksi pengguna lain.');
        }

        DB::transaction(function () use ($user) {

            // 1. Hapus seluruh transaksi pengguna
            $user->transactions()->delete();

            // 2. Hapus seluruh budget pengguna
            $user->budgets()->delete();

            // 3. Hapus seluruh saving goals pengguna
            $user->savingGoals()->delete();

            // 4. Hapus kategori pribadi pengguna
            $user->categories()->delete();

            // 5. Hapus seluruh wallet pengguna
            $user->wallets()->delete();

            // 6. Hapus akun pengguna
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna dan seluruh data terkait berhasil dihapus.');
    }
}
