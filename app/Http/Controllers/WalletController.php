<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateWallet($request);
        $data['user_id'] = Auth::id();

        Wallet::create($data);

        return back()->with('success', 'Dompet berhasil ditambahkan.');
    }

    public function update(Request $request, Wallet $wallet): RedirectResponse
    {
        abort_unless($wallet->user_id === Auth::id(), 403);

        $data = $this->validateWallet($request, $wallet->id);
        $wallet->update($data);

        return back()->with('success', 'Dompet berhasil diperbarui.');
    }

    public function destroy(Wallet $wallet): RedirectResponse
    {
        abort_unless($wallet->user_id === Auth::id(), 403);

        if ($wallet->transactions()->exists()) {
            return back()->withErrors(['wallet' => 'Dompet tidak bisa dihapus karena masih memiliki transaksi.']);
        }

        if (Wallet::where('user_id', Auth::id())->count() <= 1) {
            return back()->withErrors(['wallet' => 'Minimal harus ada 1 dompet.']);
        }

        $wallet->delete();

        return back()->with('success', 'Dompet berhasil dihapus.');
    }

    private function validateWallet(Request $request, ?int $ignoreId = null): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                function (string $_attribute, mixed $value, \Closure $fail) use ($ignoreId) {
                    $exists = Wallet::where('user_id', Auth::id())
                        ->whereRaw('LOWER(name) = ?', [mb_strtolower((string) $value)])
                        ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                        ->exists();

                    if ($exists) {
                        $fail('Nama dompet sudah ada, gunakan nama lain.');
                    }
                },
            ],
            'type' => ['required', 'in:cash,bank,ewallet'],
            'initial_balance' => ['required', 'integer', 'min:0', 'max:999999999999'],
        ]);
    }
}
