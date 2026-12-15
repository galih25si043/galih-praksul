@extends('layouts.app')

@section('title', 'Pertemuan 13 - Upload Files')
@section('heading', 'Pertemuan 13: Upload Files (Single & Multiple)')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    .cropper-view-box,
    .cropper-face {
        border-radius: 50%;
    }
    .cropper-view-box {
        outline: 2px solid #435ebe;
        outline-color: rgba(67, 94, 190, 0.85);
    }
</style>

<section class="row">
    <!-- Alert Notifikasi -->
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Skenario 1: Single File Upload (Update Photo Profile + Crop & Zoom Lingkaran) -->
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="bi bi-person-circle text-primary me-2"></i>1. Single File Upload (Photo Profile)</h4>
            </div>
            <div class="card-body text-center">
                <!-- Tampilan Foto Profil Saat Ini -->
                <div id="currentAvatarWrapper" class="mb-3 d-flex justify-content-center">
                    <div class="rounded-circle overflow-hidden shadow-sm" style="width: 150px; height: 150px; border: 4px solid #435ebe; background: #f8f9fa;">
                        @if ($user && $user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-100 h-100" style="object-fit: cover;">
                        @else
                            <img src="{{ asset('template/assets/images/faces/1.jpg') }}" alt="Default Avatar" class="w-100 h-100" style="object-fit: cover;">
                        @endif
                    </div>
                </div>

                <!-- Area Penyesuaian / Crop Lingkaran (Muncul saat file dipilih) -->
                <div id="cropAreaWrapper" class="mb-3 d-none">
                    <div class="mx-auto rounded overflow-hidden border" style="max-width: 280px; height: 240px; background: #1e1e2d;">
                        <img id="cropImageTarget" style="max-width: 100%; display: block;">
                    </div>
                    <div class="mt-2 px-3">
                        <label class="form-label small text-muted mb-1"><i class="bi bi-zoom-in me-1"></i>Geser foto di atas & atur Zoom agar pas di bulatan:</label>
                        <input type="range" id="zoomSlider" class="form-range" min="0.1" max="3" step="0.05" value="1">
                    </div>
                </div>

                <h5 class="mb-0">{{ $user->name ?? 'Galih Admin' }}</h5>
                <small class="text-muted d-block mb-3">{{ $user->email ?? 'admin@gmail.com' }} ({{ strtoupper($user->role ?? 'admin') }})</small>

                <form id="avatarForm" action="/pertemuan-13/avatar" method="POST" enctype="multipart/form-data" class="text-start">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Foto Profil Baru (Max 2MB)</label>
                        <input type="file" name="avatar" id="avatarInput" class="form-control" accept="image/*" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" id="cancelCropBtn" class="btn btn-light-secondary d-none">Batal</button>
                        <button type="submit" id="submitAvatarBtn" class="btn btn-primary w-100">
                            <i class="bi bi-upload me-1"></i> Simpan & Update Photo Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Skenario 2: Multiple File Upload (Admin Upload Produk) -->
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="bi bi-images text-success me-2"></i>2. Multiple File Upload (Data Produk Admin)</h4>
            </div>
            <div class="card-body">
                <form action="/pertemuan-13/products" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Laptop ASUS ROG" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" placeholder="15000000" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Produk</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi singkat produk..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Gambar Produk (Bisa pilih lebih dari 1 file sekaligus)</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                        <small class="text-muted">Tahan tombol <strong>Ctrl</strong> saat memilih file untuk memilih beberapa gambar sekaligus.</small>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-cloud-plus-fill me-1"></i> Simpan Produk & Upload Banyak Gambar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tampilan Galeri Produk di Sisi Guest -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0"><i class="bi bi-shop text-warning me-2"></i>Tampilan Produk di Sisi Guest (Hasil Multiple Upload)</h4>
                <span class="badge bg-light-primary text-primary">{{ $products->count() }} Produk</span>
            </div>
            <div class="card-body">
                @if ($products->isEmpty())
                    <div class="text-center text-muted py-4">
                        Belum ada produk yang diupload. Silakan tambah produk dengan beberapa gambar di form sebelah kanan atas!
                    </div>
                @else
                    <div class="row">
                        @foreach ($products as $product)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border shadow-sm h-100 mb-0 overflow-hidden">
                                    <!-- Carousel Slider Gambar Produk -->
                                    <div id="carouselProduct{{ $product->id }}" class="carousel slide bg-dark" data-bs-ride="false">
                                        <div class="carousel-inner">
                                            @foreach ($product->images as $index => $img)
                                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                    <img src="{{ asset('storage/' . $img->image_path) }}" class="d-block w-100" style="height: 230px; object-fit: contain; background: #1e1e2d;" alt="{{ $product->name }}">
                                                </div>
                                            @endforeach
                                        </div>
                                        @if ($product->images->count() > 1)
                                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduct{{ $product->id }}" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                                                <span class="visually-hidden">Previous</span>
                                            </button>
                                            <button class="carousel-control-next" type="button" data-bs-target="#carouselProduct{{ $product->id }}" data-bs-slide="next">
                                                <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                                                <span class="visually-hidden">Next</span>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Thumbnail Strip di Bawah Slider -->
                                    @if ($product->images->count() > 1)
                                        <div class="d-flex justify-content-center gap-2 p-2 bg-light border-bottom">
                                            @foreach ($product->images as $index => $img)
                                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                                     data-bs-target="#carouselProduct{{ $product->id }}"
                                                     data-bs-slide-to="{{ $index }}"
                                                     class="rounded border"
                                                     style="width: 48px; height: 48px; object-fit: cover; cursor: pointer;"
                                                     title="Lihat foto {{ $index + 1 }}">
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="card-title mb-0">{{ $product->name }}</h5>
                                            <span class="badge bg-info">{{ $product->images->count() }} Foto</span>
                                        </div>
                                        <h6 class="text-primary mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</h6>
                                        <p class="card-text small text-muted mb-0">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
                                    </div>
                                    <div class="card-footer bg-transparent border-top-0">
                                        <form action="/pertemuan-13/products/{{ $product->id }}" method="POST" onsubmit="return confirm('Hapus produk ini beserta semua fotonya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Hapus Produk</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Rangkuman Jawaban 3 Pertanyaan Analisis Pertemuan 13 -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="bi bi-journal-code text-info me-2"></i>Analisis & Pembahasan Pertemuan 13</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>1. Alur File dari Upload hingga Ditampilkan di Web (Code Flow)</h6>
                    <p class="text-muted small mb-0">User memilih file pada form dengan atribut <code>enctype="multipart/form-data"</code> → Request dikirim ke Controller → Validasi tipe & ukuran file (<code>$request->validate()</code>) → File fisik disimpan ke direktori <code>storage/app/public/...</code> menggunakan <code>->store('folder', 'public')</code> → Path/nama file hasil penyimpanan dicatat ke database → File diakses kembali di Blade melalui symlink <code>public/storage</code> menggunakan helper <code>asset('storage/' . $path)</code>.</p>
                </div>
                <hr>
                <div class="mb-3">
                    <h6>2. Apa yang Disimpan di Database vs Storage & Mengapa Dipisahkan?</h6>
                    <p class="text-muted small mb-0"><strong>Storage</strong> menyimpan file biner/fisik asli (gambar/dokumen), sedangkan <strong>Database</strong> hanya menyimpan teks alamat relatif (<em>path/filename</em>) file tersebut. Pemisahan ini dilakukan agar ukuran database tetap ringan, query cepat, mudah di-backup, serta memungkinkan file statis disajikan langsung oleh web server atau CDN tanpa membebani mesin database.</p>
                </div>
                <hr>
                <div>
                    <h6>3. Perbedaan Implementasi Single File Upload vs Multiple File Upload</h6>
                    <ul class="text-muted small mb-0">
                        <li><strong>Form HTML:</strong> Single menggunakan <code>name="avatar"</code> tanpa atribut tambahan; Multiple menggunakan nama array <code>name="images[]"</code> serta atribut <code>multiple</code>.</li>
                        <li><strong>Controller:</strong> Single menerima 1 objek <code>UploadedFile</code> lewat <code>$request->file('avatar')->store(...)</code>; Multiple menerima <em>array</em> file yang harus diiterasi menggunakan perulangan <code>foreach ($request->file('images') as $image)</code>.</li>
                        <li><strong>Database:</strong> Single cukup disimpan sebagai 1 kolom (misal kolom <code>avatar</code> di tabel <code>users</code>); Multiple membutuhkan tabel terpisah dengan relasi <em>One-to-Many</em> (tabel <code>products</code> memiliki banyak <code>product_images</code>).</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
    let cropper = null;
    const avatarInput = document.getElementById('avatarInput');
    const currentAvatarWrapper = document.getElementById('currentAvatarWrapper');
    const cropAreaWrapper = document.getElementById('cropAreaWrapper');
    const cropImageTarget = document.getElementById('cropImageTarget');
    const zoomSlider = document.getElementById('zoomSlider');
    const cancelCropBtn = document.getElementById('cancelCropBtn');
    const avatarForm = document.getElementById('avatarForm');

    avatarInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            cropImageTarget.src = event.target.result;
            currentAvatarWrapper.classList.add('d-none');
            cropAreaWrapper.classList.remove('d-none');
            cancelCropBtn.classList.remove('d-none');

            if (cropper) cropper.destroy();
            cropper = new Cropper(cropImageTarget, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.85,
                cropBoxMovable: false,
                cropBoxResizable: false,
                guides: false,
                center: true,
                highlight: false,
                background: false,
                ready() {
                    zoomSlider.value = 1;
                }
            });
        };
        reader.readAsDataURL(file);
    });

    zoomSlider.addEventListener('input', function () {
        if (cropper) {
            cropper.zoomTo(parseFloat(this.value));
        }
    });

    cancelCropBtn.addEventListener('click', function () {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        avatarInput.value = '';
        cropAreaWrapper.classList.add('d-none');
        cancelCropBtn.classList.add('d-none');
        currentAvatarWrapper.classList.remove('d-none');
    });

    avatarForm.addEventListener('submit', function (e) {
        if (!cropper) return;
        e.preventDefault();

        cropper.getCroppedCanvas({
            width: 400,
            height: 400,
            imageSmoothingQuality: 'high'
        }).toBlob(function (blob) {
            const formData = new FormData(avatarForm);
            formData.set('avatar', blob, 'avatar.png');

            fetch(avatarForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(() => {
                window.location.reload();
            });
        }, 'image/png');
    });
</script>
@endsection