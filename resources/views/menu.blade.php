@extends('layouts.admin')

@section('title', 'Hasil Pengujian Lighthouse')
@section('page-title', 'Hasil Pengujian Lighthouse')

@section('content')

    <div class="card card-primary card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-speedometer2 me-2"></i>
                Dokumentasi Hasil Pengujian Lighthouse
            </h3>
        </div>

        <div class="card-body">
            <p class="mb-0">
                Halaman ini menampilkan dokumentasi hasil pengujian website
                menggunakan Lighthouse.
            </p>
        </div>
    </div>

    @for ($i = 1; $i <= 7; $i++)
        <div class="card mb-4">
            <div class="card-body text-center">
                <img
                    src="{{ asset('images/lighthouse/lighthouse' . $i . '.png') }}"
                    alt="Dokumentasi Lighthouse {{ $i }}"
                    class="img-fluid rounded border"
                    style="max-width: 100%;"
                >
            </div>
        </div>
    @endfor

     <!-- Analisis Hasil Pengujian Lighthouse -->
    <div class="card card-primary card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-clipboard-data me-2"></i>
                Analisis Hasil Pengujian Lighthouse
            </h3>
        </div>

        <div class="card-body">

            <h4 class="fw-bold mb-4">5 Hal yang Perlu Diperbaiki pada Website Traveloka</h4>

            <!-- Analisis 1 -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">1. Meningkatkan Kecepatan Loading Halaman (Performance)</h5>
                </div>
                <div class="card-body">
                    <p><strong>Permasalahan:</strong> Website Traveloka membutuhkan waktu cukup lama untuk menampilkan konten dan menyelesaikan proses pemuatan halaman.</p>

                    <p><strong>Bukti hasil Lighthouse:</strong></p>
                    <ul>
                        <li>First Contentful Paint (FCP): 2,3 detik.</li>
                        <li>Largest Contentful Paint (LCP): 6,2 detik.</li>
                        <li>Speed Index: 10,3 detik.</li>
                        <li>Performance Score: 36.</li>
                    </ul>

                    <p><strong>Dampak:</strong> Pengguna harus menunggu cukup lama sampai halaman dan konten utama website tampil. Hal ini dapat mengurangi kenyamanan pengguna.</p>

                    <p class="mb-0"><strong>Rekomendasi perbaikan:</strong> Mengoptimalkan kecepatan pemuatan halaman dengan mengurangi ukuran file, menggunakan teknik lazy loading pada gambar, serta mengoptimalkan proses pemuatan CSS dan JavaScript.</p>
                </div>
            </div>

            <!-- Analisis 2 -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">2. Mengoptimalkan Penggunaan Gambar</h5>
                </div>
                <div class="card-body">
                    <p><strong>Permasalahan:</strong> Website memiliki gambar yang belum dioptimalkan dan beberapa elemen gambar belum memiliki atribut ukuran yang jelas.</p>

                    <p><strong>Bukti hasil Lighthouse:</strong></p>
                    <ul>
                        <li>Improve image delivery: estimasi penghematan 732 KiB.</li>
                        <li>Image elements do not have explicit width and height.</li>
                    </ul>

                    <p><strong>Dampak:</strong> Ukuran gambar yang terlalu besar dapat memperlambat loading website dan gambar yang tidak memiliki ukuran jelas berpotensi menyebabkan pergeseran tata letak halaman.</p>

                    <p class="mb-0"><strong>Rekomendasi perbaikan:</strong> Mengompres gambar, menggunakan format WebP atau AVIF, menerapkan lazy loading, serta menambahkan atribut width dan height pada setiap gambar.</p>
                </div>
            </div>

            <!-- Analisis 3 -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">3. Memperbaiki Aksesibilitas Website (Accessibility)</h5>
                </div>
                <div class="card-body">
                    <p><strong>Permasalahan:</strong> Masih terdapat elemen website yang belum memenuhi standar aksesibilitas sehingga menyulitkan sebagian pengguna dalam memahami dan menggunakan website.</p>

                    <p><strong>Bukti hasil Lighthouse:</strong></p>
                    <ul>
                        <li>Image elements do not have alt attributes.</li>
                        <li>Links do not have a discernible name.</li>
                        <li>Background and foreground colors do not have a sufficient contrast ratio.</li>
                        <li>Accessibility Score: 76.</li>
                    </ul>

                    <p><strong>Dampak:</strong> Pengguna yang menggunakan screen reader atau memiliki keterbatasan penglihatan dapat mengalami kesulitan saat mengakses informasi dan navigasi website.</p>

                    <p class="mb-0"><strong>Rekomendasi perbaikan:</strong> Menambahkan atribut alt pada gambar, memberikan nama yang jelas pada setiap link, meningkatkan kontras warna teks dengan latar belakang, serta memperbaiki struktur heading.</p>
                </div>
            </div>

            <!-- Analisis 4 -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">4. Meningkatkan Keamanan dan Kualitas Implementasi Website (Best Practices)</h5>
                </div>
                <div class="card-body">
                    <p><strong>Permasalahan:</strong> Lighthouse menemukan beberapa masalah terkait penggunaan cookie pihak ketiga dan error pada browser.</p>

                    <p><strong>Bukti hasil Lighthouse:</strong></p>
                    <ul>
                        <li>Uses third-party cookies: 45 cookies found.</li>
                        <li>Browser errors were logged to the console.</li>
                        <li>Issues were logged in Chrome DevTools.</li>
                        <li>Best Practices Score: 73.</li>
                    </ul>

                    <p><strong>Dampak:</strong> Error pada browser dapat mengganggu fungsi tertentu pada website. Penggunaan cookie pihak ketiga juga perlu dievaluasi dari sisi keamanan dan privasi pengguna.</p>

                    <p class="mb-0"><strong>Rekomendasi perbaikan:</strong> Memeriksa dan memperbaiki error JavaScript pada console, mengevaluasi penggunaan cookie pihak ketiga, serta menerapkan kebijakan keamanan seperti Content Security Policy (CSP).</p>
                </div>
            </div>

            <!-- Analisis 5 -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">5. Memperbaiki Optimasi Mesin Pencari (SEO)</h5>
                </div>
                <div class="card-body">
                    <p><strong>Permasalahan:</strong> Website mengalami masalah pada pengindeksan halaman oleh mesin pencari.</p>

                    <p><strong>Bukti hasil Lighthouse:</strong></p>
                    <ul>
                        <li>Page is blocked from indexing.</li>
                        <li>Image elements do not have alt attributes.</li>
                        <li>SEO Score: 61.</li>
                    </ul>

                    <p><strong>Dampak:</strong> Halaman website berpotensi tidak muncul dalam hasil pencarian Google sehingga dapat mengurangi peluang pengguna menemukan informasi dan layanan Traveloka melalui mesin pencari.</p>

                    <p class="mb-0"><strong>Rekomendasi perbaikan:</strong> Memeriksa konfigurasi robots.txt dan meta robots, memastikan halaman yang seharusnya diindeks tidak menggunakan atribut noindex, serta menambahkan atribut alt pada gambar.</p>
                </div>
            </div>

        </div>
    </div>

@endsection
