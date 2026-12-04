<?php

namespace App\Http\Controllers;

use App\Models\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentStatusController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('name'))) {
            $request->merge(['name' => trim($request->input('name'))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('payment_statuses', 'name')],
        ], [
            'name.required' => 'Nama status wajib diisi.',
            'name.max' => 'Nama status maksimal 20 karakter.',
            'name.unique' => 'Status tersebut sudah tersedia.',
        ]);

        PaymentStatus::create($validated);

        return redirect()->route('pengaturan.index', ['tab' => 'status'])
            ->with('status', 'Status pembayaran berhasil ditambahkan.');
    }

    public function destroy(PaymentStatus $paymentStatus): RedirectResponse
    {
        if ($paymentStatus->pelanggans()->exists()) {
            return redirect()->route('pengaturan.index', ['tab' => 'status'])
                ->withErrors(['status' => 'Status ini masih digunakan pelanggan. Ubah status pelanggan terlebih dahulu.']);
        }

        if (PaymentStatus::query()->count() <= 1) {
            return redirect()->route('pengaturan.index', ['tab' => 'status'])
                ->withErrors(['status' => 'Minimal satu status pembayaran harus tersedia.']);
        }

        $paymentStatus->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'status'])
            ->with('status', 'Status pembayaran berhasil dihapus.');
    }
}
