<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        Auth::user()->transactions()->create($data);

        return back()->with('success', 'Transaksi berhasil disimpan.');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless((int) $request->user()->getAuthIdentifier() === (int) $transaction->user_id, 403);
        $transaction->update($this->validatedData($request));

        return back()->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        abort_unless((int) $transaction->user_id === (int) Auth::id(), 403);
        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $user = Auth::user();
        $data = $request->validate([
            'wallet_id' => ['required', 'integer', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'to_wallet_id' => ['nullable', 'required_if:type,transfer', 'integer', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'category_id' => ['nullable', 'required_unless:type,transfer', 'integer', Rule::exists('categories', 'id')->where('user_id', $user->id)],
            'type' => ['required', 'in:income,expense,transfer'],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        if ($data['type'] === 'transfer') {
            if ((int) $data['wallet_id'] === (int) $data['to_wallet_id']) {
                throw ValidationException::withMessages(['to_wallet_id' => 'Dompet tujuan harus berbeda dari dompet asal.']);
            }
            $data['category_id'] = null;
        } else {
            $category = $user->categories()->findOrFail($data['category_id']);
            if ($category->type !== $data['type']) {
                throw ValidationException::withMessages(['category_id' => 'Kategori harus sesuai dengan jenis transaksi.']);
            }
            $data['to_wallet_id'] = null;
        }

        return $data;
    }
}
