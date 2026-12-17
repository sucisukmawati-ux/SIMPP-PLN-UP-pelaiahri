<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\TemplateNotifikasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:20'],
        ]);

        $search = $validated['search'] ?? null;
        $status = $validated['status'] ?? null;

        $notifikasis = Notifikasi::query()
            ->with('pelanggan')
            ->when($search, function (Builder $query, string $search): void {
                $query->whereHas(
                    'pelanggan',
                    fn (Builder $query) => $query->where('nama', 'like', "%{$search}%"),
                );
            })
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('notifikasi', [
            'notifikasis' => $notifikasis,
            'search' => $search,
            'status' => $status,
            'statusOptions' => [
                Notifikasi::STATUS_TERKIRIM,
                Notifikasi::STATUS_BELUM_TERKIRIM,
                Notifikasi::STATUS_GAGAL,
            ],
            'totalNotifikasi' => Notifikasi::query()->count(),
            'terkirimCount' => Notifikasi::query()
                ->where('status', Notifikasi::STATUS_TERKIRIM)
                ->count(),
            'gagalCount' => Notifikasi::query()
                ->where('status', Notifikasi::STATUS_GAGAL)
                ->count(),
            'belumDibacaCount' => Notifikasi::query()
                ->where('status', Notifikasi::STATUS_TERKIRIM)
                ->whereNull('dibaca_pada')
                ->count(),
        ]);
    }

    public function template(): View
    {
        return view('notifikasi.template', [
            'templateNotifikasis' => TemplateNotifikasi::query()
                ->orderBy('urutan')
                ->orderBy('id')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function templateStore(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->templateRules());

        TemplateNotifikasi::create([
            ...collect($validated)->except(['gambar', 'hapus_gambar'])->all(),
            'gambar' => $request->hasFile('gambar')
                ? $request->file('gambar')->store('template-notifikasi', 'public')
                : null,
            'jadwal' => TemplateNotifikasi::JADWAL_BULANAN,
            'urutan' => ((int) TemplateNotifikasi::query()->max('urutan')) + 1,
            'aktif' => true,
        ]);

        return redirect()->route('notifikasi.template')
            ->with('status', 'Template notifikasi berhasil ditambahkan.');
    }

    public function templateUpdate(Request $request, TemplateNotifikasi $templateNotifikasi): RedirectResponse
    {
        $validated = $request->validate($this->templateRules($templateNotifikasi));

        $attributes = collect($validated)->except(['gambar', 'hapus_gambar'])->all();

        if ($request->hasFile('gambar')) {
            if ($templateNotifikasi->gambar !== null && $templateNotifikasi->gambar !== '') {
                Storage::disk('public')->delete($templateNotifikasi->gambar);
            }

            $attributes['gambar'] = $request->file('gambar')->store('template-notifikasi', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            if ($templateNotifikasi->gambar !== null && $templateNotifikasi->gambar !== '') {
                Storage::disk('public')->delete($templateNotifikasi->gambar);
            }

            $attributes['gambar'] = null;
        }

        $templateNotifikasi->update($attributes);

        return redirect()->route('notifikasi.template')
            ->with('status', 'Template notifikasi berhasil diperbarui.');
    }

    public function templateDestroy(TemplateNotifikasi $templateNotifikasi): RedirectResponse
    {
        $templateNotifikasi->delete();

        return redirect()->route('notifikasi.template')
            ->with('status', 'Template notifikasi berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function templateRules(?TemplateNotifikasi $templateNotifikasi = null): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('template_notifikasis', 'nama')->ignore($templateNotifikasi),
            ],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:10000'],
            'link_url' => ['nullable', 'url'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['nullable', 'boolean'],
        ];
    }
}
