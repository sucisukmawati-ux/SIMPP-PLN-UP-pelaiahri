<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PaymentStatus;
use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use App\Models\User;
use App\Rules\PasswordByteLength;
use App\Services\PelangganWorkbookImporter;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function display(): View
    {
        $pelangganList = Pelanggan::query()
            ->orderBy('nama')
            ->get([
                'idpel',
                'id_pelanggan',
                'nama',
                'alamat',
                'nomor_kwh',
                'kddk',
                'tarif',
                'daya',
                'nomor_telepon',
                'total_tagihan',
                'status_pembayaran',
                'latitude',
                'longitude',
            ]);

        $recipientCounts = $pelangganList
            ->countBy(static fn (Pelanggan $pelanggan): string => (string) $pelanggan->status_pembayaran);

        return view('pelanggan', [
            'pelangganList' => $pelangganList,
            'tagihanList' => $pelangganList
                ->filter(static fn (Pelanggan $pelanggan): bool => $pelanggan->total_tagihan !== null)
                ->values(),
            'tarifOptions' => $pelangganList->pluck('tarif')->filter()->unique()->sort()->values(),
            'paymentStatusOptions' => PaymentStatus::query()->orderBy('id')->pluck('name'),
            'notificationTemplates' => TemplateNotifikasi::query()
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(['id', 'nama']),
            'notificationStatusOptions' => PaymentStatus::query()
                ->orderBy('id')
                ->pluck('name')
                ->map(static fn (string $name): array => [
                    'name' => $name,
                    'count' => (int) ($recipientCounts[$name] ?? 0),
                ])
                ->values(),
            'nomorTeleponCount' => $pelangganList
                ->filter(static fn (Pelanggan $pelanggan): bool => filled($pelanggan->nomor_telepon))
                ->count(),
        ]);
    }

    public function settings(): View
    {
        return view('pengaturan', [
            'activityLogs' => ActivityLog::query()
                ->latest()
                ->limit(100)
                ->get(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($request->user()->id),
            ],
            'password' => ['nullable', 'string', 'confirmed', new PasswordByteLength],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = $request->user();
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();
        $this->recordActivity($request->user(), 'Perbarui Profil', 'Nama dan/atau data profil administrator diperbarui.');

        return redirect()->route('pengaturan.index', ['tab' => 'profile'])
            ->with('status', 'Profil berhasil diperbarui.');
    }

    public function updateProfilePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'profile_photo.required' => 'Pilih foto profil yang ingin diunggah.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $user = $request->user();
        $previousPath = $user->profile_photo_path;
        $newPath = $request->file('profile_photo')->store('profile-photos', 'public');

        $user->profile_photo_path = $newPath;
        $user->save();

        if ($previousPath && $previousPath !== $newPath) {
            Storage::disk('public')->delete($previousPath);
        }

        $this->recordActivity($user, 'Perbarui Foto Profil', 'Foto profil administrator diperbarui.');

        return redirect()->route('pengaturan.index', ['tab' => 'profile'])
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function destroyProfilePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->profile_photo_path) {
            return redirect()->route('pengaturan.index', ['tab' => 'profile'])
                ->with('status', 'Foto profil belum diatur.');
        }

        Storage::disk('public')->delete($user->profile_photo_path);
        $user->profile_photo_path = null;
        $user->save();

        $this->recordActivity($user, 'Hapus Foto Profil', 'Foto profil administrator dihapus.');

        return redirect()->route('pengaturan.index', ['tab' => 'profile'])
            ->with('status', 'Foto profil berhasil dihapus.');
    }

    public function destroyByIdPelanggan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_pelanggan' => ['required', 'string'],
            'confirmation' => ['required', 'string'],
        ], [
            'id_pelanggan.required' => 'IDPEL pelanggan wajib diisi.',
            'confirmation.required' => 'Ketik HAPUS untuk konfirmasi.',
        ]);

        $pelanggan = Pelanggan::query()
            ->where('id_pelanggan', $validated['id_pelanggan'])
            ->first();

        $errors = [];

        if (! $pelanggan) {
            $errors['id_pelanggan'] = 'Pelanggan dengan IDPEL tersebut tidak ditemukan.';
        }

        if ($validated['confirmation'] !== 'HAPUS') {
            $errors['confirmation'] = 'Konfirmasi penghapusan harus bertuliskan HAPUS.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $pelanggan->delete();
        $this->recordActivity($request->user(), 'Hapus Pelanggan', 'Pelanggan '.$validated['id_pelanggan'].' berhasil dihapus.');

        return redirect()->route('pengaturan.index', ['tab' => 'delete'])
            ->with('status', 'Pelanggan berhasil dihapus.');
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = $validated['search'] ?? null;

        $pelangganList = Pelanggan::query()
            ->when($search, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('id_pelanggan', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('petugas', 'like', "%{$search}%")
                        ->orWhere('nomor_telepon', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', [
            'pelangganList' => $pelangganList,
            'search' => $search,
        ]);
    }

    public function locations(): View
    {
        return view('pelanggan.locations', [
            'pelangganList' => Pelanggan::query()->orderBy('nama')->paginate(20),
        ]);
    }

    public function importForm(): View
    {
        return view('pelanggan.import');
    }

    public function notifications(): View
    {
        return view('pelanggan.notifications', [
            'pelangganList' => Pelanggan::query()
                ->where('status', 'aktif')
                ->whereNotNull('nomor_telepon')
                ->where('nomor_telepon', '!=', '')
                ->orderBy('nama')
                ->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $pelanggan = Pelanggan::create($request->validate($this->rules(), $this->messages()));
        $this->recordActivity($request->user(), 'Tambah Pelanggan', 'Pelanggan '.$pelanggan->id_pelanggan.' - '.$pelanggan->nama.' berhasil ditambahkan.');

        return redirect()->route('pelanggan.show', $pelanggan)
            ->with('status', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan): View
    {
        return view('pelanggan.show', ['pelanggan' => $pelanggan]);
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->update($request->validate($this->rules($pelanggan), $this->messages()));
        $this->recordActivity($request->user(), 'Perbarui Pelanggan', 'Pelanggan '.$pelanggan->id_pelanggan.' - '.$pelanggan->nama.' berhasil diperbarui.');

        return redirect()->route('pelanggan.show', $pelanggan)
            ->with('status', 'Data pelanggan berhasil diperbarui.');
    }

    public function updatePaymentStatus(Request $request, Pelanggan $pelanggan): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status_pembayaran' => ['required', Rule::exists('payment_statuses', 'name')],
        ], [
            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.exists' => 'Status pembayaran tidak valid.',
        ]);

        $pelanggan->update($validated);
        $this->recordActivity($request->user(), 'Ubah Status Pembayaran', 'Status pembayaran pelanggan '.$pelanggan->id_pelanggan.' diubah menjadi '.$pelanggan->status_pembayaran.'.');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status pembayaran berhasil diperbarui.',
                'status_pembayaran' => $pelanggan->status_pembayaran,
            ]);
        }

        return redirect()->route('pelanggan.index')
            ->with('status', 'Status pembayaran berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        $customerId = $pelanggan->id_pelanggan;
        $customerName = $pelanggan->nama;
        $pelanggan->delete();
        $this->recordActivity(request()->user(), 'Hapus Pelanggan', 'Pelanggan '.$customerId.' - '.$customerName.' berhasil dihapus.');

        return redirect()->route('pengaturan.index', ['tab' => 'delete'])
            ->with('status', 'Data pelanggan berhasil dihapus.');
    }

    public function import(Request $request, PelangganWorkbookImporter $workbookImporter): RedirectResponse
    {
        $uploadedFile = $request->file('file');
        $isWorkbook = strtolower($uploadedFile?->getClientOriginalExtension() ?? '') === 'xlsx';
        $fileRules = $isWorkbook
            ? ['required', 'file', 'extensions:xlsx', 'max:10240']
            : ['required', 'file', 'mimes:csv,txt', 'max:10240'];
        $validated = $request->validate(['file' => $fileRules]);
        $file = $validated['file'];
        $records = $isWorkbook
            ? $workbookImporter->read($file->getPathname())
            : $this->readCsv($file);

        $paymentStatuses = PaymentStatus::query()->orderBy('id')->pluck('name')->all();

        if ($paymentStatuses === []) {
            throw ValidationException::withMessages([
                'file' => 'Belum ada status pembayaran. Tambahkan status terlebih dahulu di Pengaturan.',
            ]);
        }

        $defaultPaymentStatus = in_array('Belum Bayar', $paymentStatuses, true)
            ? 'Belum Bayar'
            : $paymentStatuses[0];

        foreach ($records as &$record) {
            $providedStatus = $record['status_pembayaran'] ?? null;
            $record['status_pembayaran'] = is_string($providedStatus) && trim($providedStatus) !== ''
                ? trim($providedStatus)
                : $defaultPaymentStatus;
        }
        unset($record);

        $this->validateImportRecords($records, ! $isWorkbook, $paymentStatuses);

        $customerIds = array_column($records, 'id_pelanggan');

        if (count(array_unique($customerIds)) !== count($customerIds)) {
            throw ValidationException::withMessages([
                'file' => 'File memiliki ID pelanggan yang duplikat.',
            ]);
        }

        if (Pelanggan::query()->whereIn('id_pelanggan', $customerIds)->exists()) {
            throw ValidationException::withMessages([
                'file' => 'Sebagian ID pelanggan di file sudah terdaftar. Hapus atau perbarui datanya terlebih dahulu.',
            ]);
        }

        DB::transaction(function () use ($records): void {
            foreach ($records as $record) {
                Pelanggan::create($record);
            }
        });
        $this->recordActivity($request->user(), 'Import Pelanggan', count($records).' pelanggan berhasil diimpor.');

        return redirect()->route('pelanggan.import.form')
            ->with('status', count($records).' pelanggan berhasil diimpor.');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function readCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getPathname(), 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'file' => 'File CSV tidak dapat dibaca.',
            ]);
        }

        try {
            $headers = fgetcsv($handle, null, ',', '"', '\\');

            if ($headers === false) {
                throw ValidationException::withMessages([
                    'file' => 'File CSV kosong atau tidak memiliki header.',
                ]);
            }

            $headers = array_map(
                static fn (mixed $header): string => mb_strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $header) ?? '')),
                $headers,
            );

            if (! in_array('id_pelanggan', $headers, true) || ! in_array('nama', $headers, true)) {
                throw ValidationException::withMessages([
                    'file' => 'Header CSV wajib memiliki kolom id_pelanggan dan nama.',
                ]);
            }

            $records = [];

            while (($values = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
                if ($values === [null]) {
                    continue;
                }

                $values = array_pad($values, count($headers), '');
                $row = array_combine($headers, array_slice($values, 0, count($headers)));

                if ($row === false) {
                    continue;
                }

                $records[] = [
                    'id_pelanggan' => trim((string) ($row['id_pelanggan'] ?? '')),
                    'nama' => trim((string) ($row['nama'] ?? '')),
                    'petugas' => trim((string) ($row['petugas'] ?? '')) ?: null,
                    'unit' => trim((string) ($row['unit'] ?? '')) ?: '22140',
                    'nomor_telepon' => trim((string) ($row['nomor_telepon'] ?? '')) ?: null,
                    'alamat' => trim((string) ($row['alamat'] ?? '')) ?: null,
                    'nomor_kwh' => trim((string) ($row['nomor_kwh'] ?? '')) ?: null,
                    'kddk' => trim((string) ($row['kddk'] ?? '')) ?: null,
                    'tarif' => trim((string) ($row['tarif'] ?? '')) ?: null,
                    'daya' => trim((string) ($row['daya'] ?? '')) ?: null,
                    'total_tagihan' => trim((string) ($row['total_tagihan'] ?? '')) ?: null,
                    'latitude' => trim((string) ($row['latitude'] ?? '')) ?: null,
                    'longitude' => trim((string) ($row['longitude'] ?? '')) ?: null,
                    'status' => mb_strtolower(trim((string) ($row['status'] ?? ''))) ?: 'aktif',
                    'status_pembayaran' => trim((string) ($row['status_pembayaran'] ?? ''))
                        ?: (trim((string) ($row['status pembayaran'] ?? '')) ?: null),
                ];

                if (count($records) > 5000) {
                    throw ValidationException::withMessages([
                        'file' => 'File CSV maksimal berisi 5.000 pelanggan.',
                    ]);
                }
            }
        } finally {
            fclose($handle);
        }

        if ($records === []) {
            throw ValidationException::withMessages([
                'file' => 'File CSV tidak berisi data pelanggan.',
            ]);
        }

        return $records;
    }

    /**
     * @param  array<int, array<string, mixed>>  $records
     */
    private function validateImportRecords(array $records, bool $requireName, array $paymentStatuses): void
    {
        foreach ($records as $index => $record) {
            $validator = Validator::make($record, [
                'id_pelanggan' => ['required', 'string', 'max:32'],
                'nama' => [$requireName ? 'required' : 'nullable', 'string', 'max:160'],
                'petugas' => ['nullable', 'string', 'max:160'],
                'unit' => ['required', 'string', 'max:32'],
                'nomor_telepon' => ['nullable', 'string', 'max:32'],
                'alamat' => ['nullable', 'string', 'max:2000'],
                'nomor_kwh' => ['nullable', 'string', 'max:32'],
                'kddk' => ['nullable', 'string', 'max:32'],
                'tarif' => ['nullable', 'string', 'max:32'],
                'daya' => ['nullable', 'integer', 'min:0'],
                'total_tagihan' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
                'status_pembayaran' => ['required', 'string', Rule::in($paymentStatuses)],
            ], [
                'status_pembayaran.in' => 'Status pembayaran tidak terdaftar.',
            ]);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'file' => 'Baris '.($index + 2).': '.$validator->errors()->first(),
                ]);
            }
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?Pelanggan $pelanggan = null): array
    {
        $customerIdRule = Rule::unique('pelanggan', 'id_pelanggan');

        if ($pelanggan !== null) {
            $customerIdRule->ignore($pelanggan);
        }

        return [
            'id_pelanggan' => ['required', 'string', 'max:32', $customerIdRule],
            'nama' => ['required', 'string', 'max:160'],
            'petugas' => ['nullable', 'string', 'max:160'],
            'unit' => ['required', 'string', 'max:32'],
            'nomor_telepon' => ['nullable', 'string', 'max:32'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'nomor_kwh' => ['nullable', 'string', 'max:32'],
            'kddk' => ['nullable', 'string', 'max:32'],
            'tarif' => ['nullable', 'string', 'max:32'],
            'daya' => ['nullable', 'integer', 'min:0'],
            'total_tagihan' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }

    private function recordActivity(?Authenticatable $user, string $action, string $description): void
    {
        ActivityLog::create([
            'user_id' => $user?->getAuthIdentifier(),
            'user_name' => $user instanceof User ? $user->name : null,
            'action' => $action,
            'description' => $description,
            'operating_system' => ActivityLog::detectOperatingSystem(request()->userAgent()),
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'id_pelanggan.required' => 'ID pelanggan wajib diisi.',
            'id_pelanggan.unique' => 'ID pelanggan tersebut sudah terdaftar.',
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'petugas.string' => 'Nama petugas harus berupa teks.',
            'unit.required' => 'Unit pelanggan wajib diisi.',
            'latitude.between' => 'Latitude harus berada di antara -90 dan 90.',
            'longitude.between' => 'Longitude harus berada di antara -180 dan 180.',
        ];
    }
}
