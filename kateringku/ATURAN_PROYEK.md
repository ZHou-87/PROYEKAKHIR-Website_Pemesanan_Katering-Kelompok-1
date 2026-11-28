# SPESIFIKASI & ATURAN WAJIB PROYEK "KATERINGKU" (MODUL III – VII)

## 1. Standar Desain UI/UX Modern, Interaktif & Mobile Android (WAJIB)
- **Gaya Visual Modern Culinary (Anti-AI Slop):** Gunakan estetika aplikasi kuliner modern (referensi Fore Coffee / Kopi Kenangan / GoFood Web) dengan font `Plus Jakarta Sans` / `Inter`, latar hangat `bg-[#FAF8F5]`, kartu bersih `bg-white border border-stone-200/80 shadow-sm rounded-2xl`, teks utama `text-stone-900`, aksen utama terakota hangat (`bg-orange-600 hover:bg-orange-700 text-white` / `text-orange-600`), dan aksen status selesai/gratis ongkir `emerald-700`.
- **Suasana Hidup & Interaktif (Tidak Kaku):** Wajib gunakan transisi halus (`transition-all duration-200`), efek kartu terangkat saat di-hover (`hover:-translate-y-1 hover:shadow-md`), zoom halus pada foto menu (`group-hover:scale-105`), efek tekan tombol (`active:scale-95`), stepper tombol `-` / `+` untuk mengatur jumlah porsi, dan animasi transisi Alpine.js (`x-transition`) pada dropdown, modal, maupun toast notifikasi.
- **Full Responsive Android & Mobile-First:** Wajib nyaman di layar HP Android (`360px`–`430px`): grid responsif (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`), tombol ramah sentuhan jempol (`min-h-[44px]`), navbar sticky dengan menu drawer mobile yang halus, serta tabel responsif (`overflow-x-auto` atau tampilan kartu di layar kecil).
- **Larangan Visual & Ikon:** DILARANG memakai gradasi ungu/neon, glassmorphism berlebihan, teks promosi klise AI, maupun emoji (`🚀`, `✨`, `🍛`, dll.) di seluruh elemen UI. Wajib gunakan **Bootstrap Icons** (`<i class="bi bi-..."></i>`) di seluruh navigasi, tombol, kartu statistik, badge status, dan empty state, serta `tabular-nums` untuk nominal Rupiah, jarak KM, dan countdown timer.

## 2. Standar Teknis Lintas Modul
- **Modul III (CRUD & Validasi):** Gunakan `Route::resource()`, Route Model Binding, Form Request terpisah (`StoreMenuRequest`, `UpdateMenuRequest`, `StoreOrderRequest`) dengan `authorize()`, `prepareForValidation()`, `rules()`, `messages()`, `attributes()`, dan `Rule::unique(...)->ignore(...)`. Wajib eager loading (`with()`, `withCount()`) karena `Model::preventLazyLoading()` aktif. Wajib definisikan `$fillable` eksplisit karena `Model::preventSilentlyDiscardingAttributes()` aktif. Gunakan `DB::table()` (`join`, `groupBy`, `DB::raw`) untuk laporan, serta `->when()` dan `->paginate(10)->withQueryString()`.
- **Modul IV (RESTful API & Fetch Client):** Endpoint API di `routes/api.php` prefix `v1` (`/api/v1/...`), middleware `ForceJsonResponse`, `Route::apiResource()`. Reuse Form Request Modul III di `Api\V1\*Controller`, bungkus JSON pakai API Resource (`MenuResource`, `OrderResource`) dengan `whenLoaded()` & `whenCounted()`. Auth Sanctum (`HasApiTokens` di `User`): `POST /api/v1/login` (`throttle:5,1`), `GET /api/v1/me`, `POST /api/v1/logout`. Kode Fetch client di `public/js/menu-client.js` tetap dipertahankan (`apiRequest()`, `ApiError`, `tanganiError()`, `esc()`, `URLSearchParams`, `tbody.onclick`, hapus token saat `401`), namun tombol/link menuju halaman `menus/api-client` disembunyikan (di-comment) di tampilan web agar tidak membingungkan pengguna dengan fitur ganda.
- **Modul V (Auth & RBAC):** Breeze (Blade) + Spatie Permission (`HasRoles`) dengan 3 role persis: `'owner'`, `'admin'`, `'customer'`. Proteksi route berlapis (`['auth', 'role:...', 'can:...']`), tampilan memakai `@role` dan `@can`.
- **Modul VI (Keamanan Web & API):**
  - Kolom `user_id` pada `orders` DILARANG masuk `$fillable`; wajib diisi di controller via `$order->user_id = $request->user()->id;`.
  - Gunakan Gate (`kelola-menu`, `validasi-pesanan`, `kelola-user`, `lihat-laporan`) untuk BFLA, dan Policy (`MenuPolicy`, `OrderPolicy`, `UserPolicy`) dengan `Gate::authorize(...)` untuk IDOR di Web maupun API.
  - Anti-XSS: wajib `{{ $var }}` di Blade (dilarang `{!! !!}`) dan `esc()` / `textContent` di JS.
  - Anti-SQLi: gunakan Eloquent/parameter binding, dan wajib validasi whitelist `in_array($sort, $allowed, true)` pada `orderBy()` dinamis.
  - Anti-CSRF: sertakan `@csrf` di semua form dan header `X-CSRF-TOKEN` pada request AJAX/fetch web.
- **Modul VII (Vercel & Supabase):** Upload foto menu wajib memakai disk `'s3'` (Supabase Storage), dilarang disk `'public'` lokal. Query wajib kompatibel PostgreSQL.

## 3. Struktur Tabel Database (DILARANG UBAH NAMA KOLOM)
- `users`: `id`, `name`, `email`, `password`
- `menus`: `id`, `name`, `category` (`'makanan'` | `'minuman'`), `description`, `price` (decimal), `min_order` (integer), `image` (string url nullable), `is_active` (boolean)
- `orders`: `id`, `user_id`, `order_code`, `event_date` (date), `delivery_method` (`'delivery'` | `'pickup'`), `distance_km` (decimal), `delivery_fee` (decimal), `delivery_address` (text), `phone`, `notes` (nullable), `total_price` (decimal), `payment_method`, `payment_expired_at` (timestamp), `order_status`
- `order_items`: `id`, `order_id`, `menu_id`, `quantity` (integer), `price_per_portion` (decimal)

## 4. Aturan Bisnis KateringKu
- **Kategori & Minimal Order:** `menus.category` hanya `'makanan'` dan `'minuman'`. Varian Tumpeng (Versi 1, 2, 3) masuk kategori `'makanan'` dengan `min_order = 1`. Nasi Kotak & Minuman memiliki `min_order = 10`.
- **Alur Checkout Single-Item + Tambah Menu:** Saat customer klik pesan pada satu menu dari Katalog atau Beranda, halaman checkout HANYA menampilkan **1 item menu yang dipilih tersebut** (jangan tampilkan semua daftar menu sekaligus), dilengkapi tombol interaktif **"+ Tambah Menu Lain"** jika customer ingin menambahkan menu lain ke dalam pesanan yang sama.
- **Pengiriman & Skema Ongkir:** `delivery_address` SELALU WAJIB diisi (`required`) meski memilih `'pickup'`. Jika `'pickup'`, `distance_km = 0` dan `delivery_fee = 0`. Jika `'delivery'`, jarak maksimal `40` km dengan perhitungan:
  - Jarak `1` sampai `2` km (`$distance_km <= 2`): **GRATIS (`Rp 0`)**.
  - Jarak di atas `2` km hingga `40` km: dibulatkan ke atas per kilometer (`$billedKm = (int) ceil($distance_km)`), mulai dari **Rp 7.000 pada km ke-3** dan bertambah **Rp 2.000 setiap kilometer berikutnya**: `$delivery_fee = 7000 + (($billedKm - 3) * 2000)` (Contoh: 3 km = Rp 7.000, 4 km = Rp 9.000, 5 km = Rp 11.000, dst. hingga maksimal 40 km).
  - `total_price = subtotal_items + delivery_fee`.
- **5 Nilai Baku `order_status`:** `'pending'`, `'waiting_validation'`, `'processed'`, `'completed'`, `'cancelled'`.
- **Pembayaran:** Tanpa upload screenshot. Halaman pembayaran menampilkan countdown timer 10 menit di pojok atas (`payment_expired_at`), tombol **Bayar** (`-> 'waiting_validation'`), dan tombol **Batalkan** (`-> 'cancelled'`). Jika waktu 10 menit habis dan belum dibayar, status otomatis menjadi `'cancelled'` (wajib divalidasi di backend controller).