<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Product;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::latest()->get();
        $events = Event::latest()->get();
        $products = Product::latest()->get();
        $productCategories = $this->getProductCategories();

        return view('website.pages.admin.dashboard', compact(
            'users',
            'events',
            'products',
            'productCategories'
        ));
    }

    // ==================== HELPER UPLOAD STORAGE PUBLIK / S3 ====================

    private function uploadPublicStorageFile(UploadedFile $file, string $folder): string
    {
        $cleanFolder = trim($folder, '/');
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $disk = config('filesystems.default', 'public');

        if ($disk === 's3') {
            $path = Storage::disk('s3')->putFileAs($cleanFolder, $file, $filename);

            if ($path === false) {
                throw new \RuntimeException('Gagal mengunggah file ke Supabase Storage (S3).');
            }

            return Storage::disk('s3')->url($path);
        }

        $destinationPath = public_path('storage/' . $cleanFolder);

        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $filename);

        return $cleanFolder . '/' . $filename;
    }

    private function deletePublicStorageFile(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        if (Str::startsWith($relativePath, ['http://', 'https://'])) {
            $s3BaseUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');

            if ($s3BaseUrl !== '' && Str::startsWith($relativePath, $s3BaseUrl . '/')) {
                $s3Key = Str::after($relativePath, $s3BaseUrl . '/');
                Storage::disk('s3')->delete($s3Key);
            }

            return;
        }

        $cleanPath = ltrim($relativePath, '/');
        $fullPath = Str::startsWith($cleanPath, 'storage/')
            ? public_path($cleanPath)
            : public_path('storage/' . $cleanPath);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    // ==================== DATA USERS ====================

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,user',
            'phone'    => 'nullable|string|max:30',
            'address'  => 'nullable|string|max:500',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'phone'    => $validated['phone'] ?? null,
            'address'  => $validated['address'] ?? null,
        ]);

        return response()->json([
            'message' => 'Akun baru berhasil ditambahkan!',
            'user'    => $user,
            'stats'   => $this->getUserStats(),
        ]);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return response()->json([
                'message' => 'Akun yang sedang aktif login tidak dapat diubah dari panel ini.',
            ], 422);
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,user',
            'phone'    => 'nullable|string|max:30',
            'address'  => 'nullable|string|max:500',
        ]);

        $user->name    = $validated['name'];
        $user->email   = $validated['email'];
        $user->role    = $validated['role'];
        $user->phone   = $validated['phone'] ?? null;
        $user->address = $validated['address'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'message' => 'Data user berhasil diperbarui!',
            'user'    => $user,
            'stats'   => $this->getUserStats(),
        ]);
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return response()->json([
                'message' => 'Akun yang sedang dipakai login tidak dapat dihapus.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'Data user berhasil dihapus!',
            'stats'   => $this->getUserStats(),
        ]);
    }

    private function getUserStats(): array
    {
        return [
            'total'  => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'users'  => User::where('role', 'user')->count(),
        ];
    }

    // ==================== DATA EVENTS (ANNOUNCEMENT) ====================

    private function resolveEventImageUrl(?string $image): ?string
    {
        if (!$image) {
            return null;
        }
        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }
        if (file_exists(public_path(ltrim($image, '/')))) {
            return asset(ltrim($image, '/'));
        }
        return asset('storage/' . ltrim($image, '/'));
    }

    private function formatEventPayload(Event $event): array
    {
        $payload = $event->toArray();
        $payload['image_url'] = $this->resolveEventImageUrl($event->image);
        return $payload;
    }

    private function getAllFormattedEvents(): array
    {
        return Event::latest()->get()->map(function (Event $ev) {
            return $this->formatEventPayload($ev);
        })->values()->all();
    }

    private function getEventStats(): array
    {
        return [
            'total'    => Event::count(),
            'active'   => Event::where('is_active', true)->count(),
            'inactive' => Event::where('is_active', false)->count(),
        ];
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'badge'       => 'required|string|max:50',
            'title'       => 'required|string|max:150',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'button_text' => 'nullable|string|max:60',
            'button_link' => 'nullable|string|max:255',
            'is_active'   => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadPublicStorageFile($request->file('image'), 'events');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $event = Event::create($validated);

        if ($event->is_active) {
            Event::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        return response()->json([
            'message' => 'Event berhasil dibuat.',
            'event'   => $this->formatEventPayload($event),
            'events'  => $this->getAllFormattedEvents(),
            'stats'   => $this->getEventStats(),
        ], 201);
    }

    public function updateEvent(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'badge'       => 'required|string|max:50',
            'title'       => 'required|string|max:150',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'button_text' => 'nullable|string|max:60',
            'button_link' => 'nullable|string|max:255',
            'is_active'   => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $this->deletePublicStorageFile($event->image);
            $event->image = $this->uploadPublicStorageFile($request->file('image'), 'events');
        }

        $event->badge       = $validated['badge'];
        $event->title       = $validated['title'];
        $event->description = $validated['description'];
        $event->button_text = $validated['button_text'] ?? null;
        $event->button_link = $validated['button_link'] ?? null;
        $event->is_active   = $request->boolean('is_active');
        $event->save();

        if ($event->is_active) {
            Event::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        return response()->json([
            'message' => 'Event berhasil diperbarui.',
            'event'   => $this->formatEventPayload($event),
            'events'  => $this->getAllFormattedEvents(),
            'stats'   => $this->getEventStats(),
        ]);
    }

    public function toggleEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->is_active = !$event->is_active;
        $event->save();

        if ($event->is_active) {
            Event::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        return response()->json([
            'message' => $event->is_active
                ? "Pengumuman \"{$event->title}\" aktif (ON). Event lain otomatis dimatikan."
                : "Pengumuman \"{$event->title}\" berhasil dinonaktifkan.",
            'event'   => $this->formatEventPayload($event),
            'events'  => $this->getAllFormattedEvents(),
            'stats'   => $this->getEventStats(),
        ]);
    }

    public function destroyEvent($id)
    {
        $event = Event::findOrFail($id);

        $this->deletePublicStorageFile($event->image);
        $event->delete();

        return response()->json([
            'message' => 'Event berhasil dihapus.',
            'events'  => $this->getAllFormattedEvents(),
            'stats'   => $this->getEventStats(),
        ]);
    }

    // ==================== DATA PRODUCTS ====================

    public function storeProduct(Request $request)
    {
        $categories = $this->getProductCategories();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|integer|min:0',
            'category'    => ['required', Rule::in($categories)],
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadPublicStorageFile($request->file('image'), 'products');
        }

        $product = Product::create([
            'name'        => $validated['name'],
            'slug'        => $this->generateUniqueSlug($validated['name']),
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'category'    => $validated['category'],
            'stock'       => $validated['stock'],
            'image'       => $imagePath,
        ]);

        $product->image_url = $this->resolveProductImageUrl($product->image);

        return response()->json([
            'message' => 'Produk baru berhasil ditambahkan ke katalog!',
            'product' => $product,
            'stats'   => $this->getProductStats(),
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $categories = $this->getProductCategories();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|integer|min:0',
            'category'    => ['required', Rule::in($categories)],
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($product->name !== $validated['name']) {
            $product->slug = $this->generateUniqueSlug($validated['name'], $product->id);
        }

        if ($request->hasFile('image')) {
            $this->deletePublicStorageFile($product->image);
            $product->image = $this->uploadPublicStorageFile($request->file('image'), 'products');
        }

        $product->name        = $validated['name'];
        $product->description = $validated['description'];
        $product->price       = $validated['price'];
        $product->category    = $validated['category'];
        $product->stock       = $validated['stock'];
        $product->save();

        $product->image_url = $this->resolveProductImageUrl($product->image);

        return response()->json([
            'message' => 'Data produk berhasil diperbarui!',
            'product' => $product,
            'stats'   => $this->getProductStats(),
        ]);
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);

        $this->deletePublicStorageFile($product->image);
        $product->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus dari katalog!',
            'stats'   => $this->getProductStats(),
        ]);
    }

    private function getProductCategories(): array
    {
        $column = DB::selectOne("SHOW COLUMNS FROM products WHERE Field = 'category'");
        if ($column && preg_match("/^enum\((.*)\)$/", $column->Type, $matches)) {
            return array_map(fn ($val) => trim($val, "'"), explode(',', $matches[1]));
        }

        return ['best_seller'];
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function resolveProductImageUrl(?string $image): ?string
    {
        if (!$image) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        if (file_exists(public_path(ltrim($image, '/')))) {
            return asset(ltrim($image, '/'));
        }

        return asset('storage/' . ltrim($image, '/'));
    }

    private function getProductStats(): array
    {
        return [
            'total'     => Product::count(),
            'total_qty' => (int) Product::sum('stock'),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
        ];
    }

    // ==================== EXPORT PDF LAPORAN DATABASE ====================

    public function exportUsersPdf()
    {
        $users = User::latest()->get();
        $stats = $this->getUserStats();

        $pdf = Pdf::loadView('website.pdf.admin.laporan-users', [
            'users'       => $users,
            'stats'       => $stats,
            'printedBy'   => Auth::user()->name ?? 'Admin',
            'printedAt'   => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Data-Users-ZZ-Toys-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportEventsPdf()
    {
        $events = Event::latest()->get();
        $stats = $this->getEventStats();

        $pdf = Pdf::loadView('website.pdf.admin.laporan-events', [
            'events'      => $events,
            'stats'       => $stats,
            'printedBy'   => Auth::user()->name ?? 'Admin',
            'printedAt'   => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Data-Event-ZZ-Toys-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportProductsPdf()
    {
        $products = Product::latest()->get();
        $stats = $this->getProductStats();

        $pdf = Pdf::loadView('website.pdf.admin.laporan-products', [
            'products'    => $products,
            'stats'       => $stats,
            'printedBy'   => Auth::user()->name ?? 'Admin',
            'printedAt'   => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Data-Product-ZZ-Toys-' . now()->format('Y-m-d') . '.pdf');
    }
}