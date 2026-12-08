<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#a9c1ff">
        <meta name="description" content="Solusi digital dan IT Inventory untuk pabrik serta kawasan berikat dari Mitra Inovasi Unggul.">
        <title>Mitra Inovasi Unggul | Solusi Digital Industri</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="m-0 font-sans text-slate-700 antialiased">
        <x-navbar active="product" />

        <main>
            <section id="product" class="bg-gradient-to-b from-[#eaf2ff] via-[#f7faff] to-white px-5 py-14 sm:px-8 sm:py-16 lg:py-20" aria-labelledby="product-title">
                <div class="mx-auto max-w-6xl">
                    <h1 id="product-title" class="mx-auto mb-9 max-w-2xl text-center text-2xl font-bold leading-tight tracking-tight text-[#103e7d] sm:mb-11 sm:text-3xl" data-reveal="up">
                        Pilihan Solusi Sesuai Kebutuhan Pabrik &amp; Kawasan Berikat.
                    </h1>

                    @if (session('status'))
                        <p class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('status') }}</p>
                    @endif
                    @if ($errors->any())
                        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:gap-8">
                        @forelse ($products as $product)
                            <article class="flex h-full flex-col rounded-xl border border-[#d2e0eb] bg-[#f5faff] p-5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg sm:p-6">
                                @if ($product->image_path)
                                    <img class="mb-4 h-40 w-full rounded-lg object-cover" src="{{ asset($product->image_path) }}" alt="" loading="lazy">
                                @endif
                                <h2 class="text-lg font-bold leading-tight text-[#4f7f9d]">{{ $product->title }}</h2>
                                <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $product->description }}</p>
                                <a class="mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#dceefa] px-4 py-2 text-sm font-semibold text-[#3d7599] hover:bg-[#b8ddf4] hover:text-[#174d79]" href="{{ route('products.show', $product->slug) }}">Selengkapnya</a>
                            </article>
                        @empty
                            <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600 sm:col-span-3">Informasi produk sedang disiapkan.</p>
                        @endforelse
                    </div>

                    <div class="hidden product-card-grid grid grid-cols-1 gap-5 sm:grid-cols-3 lg:gap-8">
                        <article class="product-card flex h-full flex-col rounded-xl border border-[#d2e0eb] bg-[#f5faff] p-5 shadow-sm transition-all duration-500 ease-in-out sm:p-6" data-product-card="inventory" data-reveal="up">
                            <div class="flex min-h-14 items-start justify-between gap-4">
                                <h2 class="text-lg font-bold leading-tight text-[#4f7f9d]">IT Inventory (ERP)</h2>
                                <svg class="h-9 w-9 shrink-0 text-[#4f7f9d]" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                                    <path d="M7 10h26v18H7zM4 31h32M17 15h6m-3-3v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p class="mt-3 min-h-16 text-sm leading-relaxed text-slate-600">
                                Pengembangan perangkat lunak dan manajemen inventaris IT untuk pertumbuhan bisnis Anda.
                            </p>
                            <div class="mt-5">
                                <h3 class="text-xs font-bold text-slate-800">Suitable for:</h3>
                                <ul class="mt-2 flex flex-col gap-1.5 text-sm text-slate-700">
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/fa-solid_warehouse.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Penerima fasilitas
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/ant-design_truck-outlined.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Mengejar efisiensi
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/fluent-emoji-high-contrast_label.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Brands
                                    </li>
                                </ul>
                            </div>
                            <button type="button" class="product-card__button mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#dceefa] px-4 py-2 text-sm font-semibold text-[#3d7599] transition-all duration-500 ease-in-out hover:bg-[#b8ddf4] hover:text-[#174d79] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3984bf]" aria-controls="product-details-inventory" aria-pressed="false" data-product-select="inventory">
                                Selengkapnya
                            </button>
                        </article>

                        <article class="product-card flex h-full flex-col rounded-xl border border-[#d2e0eb] bg-[#f5faff] p-5 shadow-sm transition-all duration-500 ease-in-out sm:p-6" data-product-card="cn-app" data-reveal="up">
                            <div class="flex min-h-14 items-start justify-between gap-4">
                                <h2 class="text-lg font-bold leading-tight text-[#4f7f9d]">CN APP</h2>
                                <svg class="h-9 w-9 shrink-0 text-[#4f7f9d]" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                                    <path d="M5 10h23v18H5zM10 32h13M16 28v4m15-18h3m-3 5h3m-3 5h3m-3-17h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p class="mt-3 min-h-16 text-sm leading-relaxed text-slate-600">
                                Aplikasi digital untuk pembuatan dan pengelolaan e-consignment note (resi digital).
                            </p>
                            <div class="mt-5">
                                <h3 class="text-xs font-bold text-slate-800">Suitable for:</h3>
                                <ul class="mt-2 flex flex-col gap-1.5 text-sm text-slate-700">
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/fa-solid_warehouse.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Penerima fasilitas
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/ant-design_truck-outlined.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Mengejar efisiensi
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/fluent-emoji-high-contrast_label.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Brands
                                    </li>
                                </ul>
                            </div>
                            <button type="button" class="product-card__button mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#dceefa] px-4 py-2 text-sm font-semibold text-[#3d7599] transition-all duration-500 ease-in-out hover:bg-[#b8ddf4] hover:text-[#174d79] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3984bf]" aria-controls="product-details-cn-app" aria-pressed="false" data-product-select="cn-app">
                                Selengkapnya
                            </button>
                        </article>

                        <article class="product-card flex h-full flex-col rounded-xl border border-[#d2e0eb] bg-[#f5faff] p-5 shadow-sm transition-all duration-500 ease-in-out sm:p-6" data-product-card="internal-app" data-reveal="up">
                            <div class="flex min-h-14 items-start justify-between gap-4">
                                <h2 class="text-lg font-bold leading-tight text-[#4f7f9d]">Basic Internal App</h2>
                                <svg class="h-9 w-9 shrink-0 text-[#4f7f9d]" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                                    <path d="M10 5h20v30H10zM15 10h10M16 26l4-5-2-1 5-6-2 5 3 1-6 7 1-3-3 2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p class="mt-3 min-h-16 text-sm leading-relaxed text-slate-600">
                                Platform yang dirancang untuk mendigitalisasi proses internal perusahaan dan memberikan efisiensi dalam operasional.
                            </p>
                            <div class="mt-5">
                                <h3 class="text-xs font-bold text-slate-800">Suitable for:</h3>
                                <ul class="mt-2 flex flex-col gap-1.5 text-sm text-slate-700">
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/fa-solid_warehouse.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Penerima fasilitas
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/ant-design_truck-outlined.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Mengejar efisiensi
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <img class="h-4 w-4 shrink-0 object-contain" src="{{ asset('images/fluent-emoji-high-contrast_label.png') }}" alt="" aria-hidden="true" width="16" height="16" loading="lazy">
                                        Brands
                                    </li>
                                </ul>
                            </div>
                            <button type="button" class="product-card__button mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#dceefa] px-4 py-2 text-sm font-semibold text-[#3d7599] transition-all duration-500 ease-in-out hover:bg-[#b8ddf4] hover:text-[#174d79] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3984bf]" aria-controls="product-details-internal-app" aria-pressed="false" data-product-select="internal-app">
                                Selengkapnya
                            </button>
                        </article>
                    </div>

                    <div class="product-details" aria-live="polite" aria-atomic="true" hidden>
                        <section class="product-details__panel" id="product-details-inventory" aria-labelledby="product-details-inventory-title" data-product-details="inventory">
                            <div class="product-details__intro">
                                <h2 id="product-details-inventory-title">IT Inventory (ERP) <span>(KB, GB, KEK, KITE, PLB)</span></h2>
                                <p>
                                    Satu dashboard untuk mengelola data perusahaan pengguna fasilitas. IT Inventory App dari MIU memetakan seluruh siklus aset: dari pengadaan, penempatan, peminjaman, hingga disposisi. Mendukung multi-location, barcode/QR, dan integrasi ke ERP/HR. Real-time, akurat, siap audit.
                                </p>
                            </div>
                            <div class="product-details__showcase-layout">
                                <div class="product-details__features">
                                    <article>
                                        <h3>Centralized Data Management</h3>
                                        <p>Seluruh data — mulai dari absensi, gudang, hingga laporan — tersimpan aman di satu dashboard terpusat. Akses cepat, data konsisten, dan keputusan bisa diambil lebih cepat dengan analitik real-time.</p>
                                    </article>
                                    <article>
                                        <h3>Smart Workflow Automation</h3>
                                        <p>Hilangkan proses manual dan spreadsheet yang membingungkan. Sistem kami mengotomatisasi approval, notifikasi, serta pelaporan, sehingga tim Anda bisa fokus pada hal yang lebih strategis.</p>
                                    </article>
                                </div>
                                <img
                                    class="product-details__demo"
                                    src="{{ asset('Video/Demo IT Inventory.gif') }}"
                                    alt="Demo animasi IT Inventory MIU"
                                    width="426"
                                    height="240"
                                    loading="lazy"
                                >
                            </div>
                            <a class="product-details__contact" href="{{ route('contact') }}">Konsultasikan kebutuhan Anda <span aria-hidden="true">→</span></a>
                        </section>

                        <section class="product-details__panel" id="product-details-cn-app" aria-labelledby="product-details-cn-app-title" data-product-details="cn-app" hidden>
                            <div class="product-details__intro">
                                <h2 id="product-details-cn-app-title">Digitalisasi Resi &amp; Dokumen Pengiriman dengan CN App <span>(CEISA 4.0 Ready)</span></h2>
                                <p>
                                    Satu platform untuk pencatatan, validasi, dan pelacakan e-Consignment Note lebih cepat, akurat, dan terstandardisasi lintas divisi. CN App membantu tim operasional, warehouse, dan compliance bekerja di jalur yang sama.
                                </p>
                            </div>
                            <div class="product-details__features">
                                <article>
                                    <h3>Dokumen Pengiriman Digital</h3>
                                    <p>Buat dan kelola e-Consignment Note dalam satu alur digital agar pencatatan serta pencarian dokumen lebih praktis.</p>
                                </article>
                                <article>
                                    <h3>Validasi &amp; Integrasi</h3>
                                    <p>Dukung validasi proses dan integrasi CEISA 4.0 serta ERP/WMS agar aliran data operasional tetap konsisten.</p>
                                </article>
                            </div>
                            <a class="product-details__contact" href="{{ route('contact') }}">Konsultasikan kebutuhan Anda <span aria-hidden="true">→</span></a>
                        </section>

                        <section class="product-details__panel" id="product-details-internal-app" aria-labelledby="product-details-internal-app-title" data-product-details="internal-app" hidden>
                            <div class="product-details__intro">
                                <h2 id="product-details-internal-app-title">Optimalkan Operasional Internal dengan Aplikasi yang Terintegrasi dan Efisien</h2>
                                <p>
                                    Aplikasi internal yang dirancang mengikuti kebutuhan perusahaan untuk membantu koordinasi antar divisi, mempercepat persetujuan, dan meningkatkan transparansi kerja.
                                </p>
                            </div>
                            <div class="product-details__showcase-layout">
                                <div class="product-details__features">
                                    <article>
                                        <h3>Warehouse & Fulfillment Sync</h3>
                                        <p>Automasi pembaruan status di WMS saat resi dibuat/diubah, serta membantu mengurangi mismatch antara fisik dan dokumen, sehingga status barang dan dokumen selalu sinkron—minim double entry.</p>
                                    </article>
                                    <article>
                                        <h3>Logistics Management & Tracking</h3>
                                        <p>Generate e-consignment dalam hitungan detik, lengkap dengan label & QR. Pantau pergerakan barang end-to-end secara real-time.</p>
                                    </article>
                                </div>
                                <img
                                    class="product-details__image"
                                    src="{{ asset('images/basic-internal-app.webp') }}"
                                    alt="Tampilan aplikasi Basic Internal App MIU"
                                    width="1280"
                                    height="652"
                                    loading="lazy"
                                >
                            </div>
                            <a class="product-details__contact" href="{{ route('contact') }}">Konsultasikan kebutuhan Anda <span aria-hidden="true">→</span></a>
                        </section>
                    </div>
                </div>
            </section>

            <section class="solution-capabilities" aria-labelledby="solution-capabilities-title" data-solution-features>
                <div class="solution-capabilities__inner">
                    <header class="solution-capabilities__heading" data-reveal="up">
                        <p class="solution-capabilities__eyebrow">Solusi MIU</p>
                        <h2 id="solution-capabilities-title">Fitur untuk Setiap Proses Bisnis</h2>
                        <p>Pilih area solusi untuk melihat bagaimana MIU membantu proses operasional bisnis Anda.</p>
                    </header>

                    <div class="solution-capabilities__tabs" role="tablist" aria-label="Kategori fitur solusi">
                        <button id="solution-tab-purchasing" type="button" role="tab" aria-controls="solution-panel-purchasing" aria-selected="true" tabindex="0" data-solution-tab="purchasing">Purchasing</button>
                        <button id="solution-tab-production" type="button" role="tab" aria-controls="solution-panel-production" aria-selected="false" tabindex="-1" data-solution-tab="production">Production</button>
                        <button id="solution-tab-sales" type="button" role="tab" aria-controls="solution-panel-sales" aria-selected="false" tabindex="-1" data-solution-tab="sales">Sales</button>
                        <button id="solution-tab-ceisa" type="button" role="tab" aria-controls="solution-panel-ceisa" aria-selected="false" tabindex="-1" data-solution-tab="ceisa">Host to Host (CEISA 4.0)</button>
                    </div>

                    <div class="solution-capabilities__panels">
                        <section id="solution-panel-purchasing" class="solution-capabilities__panel" role="tabpanel" aria-labelledby="solution-tab-purchasing" tabindex="0" data-solution-panel="purchasing">
                            <div class="solution-capabilities__intro">
                                <p>Purchasing</p>
                                <h3>Kelola pembelian dari pemesanan hingga pembayaran</h3>
                                <span>Catat pembelian material, sparepart, dan minyak; lanjutkan prosesnya melalui penerimaan barang, pembayaran, penyesuaian, hingga retur ke supplier.</span>
                            </div>
                            <ul class="solution-capabilities__features">
                                <li><span aria-hidden="true">✓</span><div><h4>Pemesanan dan penerimaan barang</h4><p>Catat Purchase Order untuk material dan sparepart, Purchase Advice untuk minyak, serta penerimaan barang dari supplier.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Faktur dan pembayaran supplier</h4><p>Kelola Purchase Invoice, pembayaran melalui kas/bank, serta pencatatan panjar atau DP kepada supplier.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Penyesuaian harga dan retur</h4><p>Catat penyesuaian harga, refund, barang reject, rencana retur, dan pengeluaran barang untuk dikembalikan ke supplier.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Laporan dan traceability</h4><p>Tinjau jurnal transaksi, laporan internal, mutasi barang IT Inventory, dan riwayat pergerakan barang.</p></div></li>
                            </ul>
                        </section>

                        <section id="solution-panel-production" class="solution-capabilities__panel" role="tabpanel" aria-labelledby="solution-tab-production" tabindex="0" data-solution-panel="production" hidden>
                            <div class="solution-capabilities__intro">
                                <p>Production</p>
                                <h3>Rencanakan produksi dan kendalikan pergerakan material</h3>
                                <span>Hubungkan rencana kerja, permintaan dan pengeluaran material, hasil produksi, hingga pencatatan sisa produksi dan proses subkontrak.</span>
                            </div>
                            <ul class="solution-capabilities__features">
                                <li><span aria-hidden="true">✓</span><div><h4>Mutasi dan permintaan material</h4><p>Catat perpindahan barang antar gudang, transfer ke area produksi, serta permintaan dan pengeluaran material untuk produksi.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Work Order dan hasil produksi</h4><p>Rencanakan pekerjaan melalui Work Order, lalu catat barang jadi yang masuk dari proses produksi.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Produk sampingan dan sisa material</h4><p>Catat hasil sampingan produksi, termasuk alur khusus Byprod SB, serta penerimaan kembali material sisa produksi.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Subkontrak dan laporan</h4><p>Catat pengiriman ke subkontraktor dan hasil yang diterima kembali, beserta laporan transaksi, mutasi, dan traceability.</p></div></li>
                            </ul>
                        </section>

                        <section id="solution-panel-sales" class="solution-capabilities__panel" role="tabpanel" aria-labelledby="solution-tab-sales" tabindex="0" data-solution-panel="sales" hidden>
                            <div class="solution-capabilities__intro">
                                <p>Sales</p>
                                <h3>Kelola dokumen penjualan hingga pembayaran customer</h3>
                                <span>Catat rencana pengeluaran barang, dokumen penjualan lokal maupun ekspor, pengiriman ke customer, dan penerimaan pembayaran dalam rangkaian transaksi yang saling terkait.</span>
                            </div>
                            <ul class="solution-capabilities__features">
                                <li><span aria-hidden="true">✓</span><div><h4>Work Order sebagai acuan penjualan</h4><p>Work Order menjadi acuan rencana produksi dan proses penjualan.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Packing list lokal dan ekspor</h4><p>Catat rencana pengeluaran barang yang akan dikirim kepada customer lokal maupun ekspor.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Faktur dan pengiriman ke customer</h4><p>Catat Sales Invoice lokal/ekspor serta pengeluaran barang untuk memenuhi pengiriman penjualan.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Penerimaan pembayaran dan laporan</h4><p>Catat Sales Receipt dan tinjau jurnal transaksi, laporan internal, mutasi barang IT Inventory, serta traceability.</p></div></li>
                            </ul>
                        </section>

                        <section id="solution-panel-ceisa" class="solution-capabilities__panel" role="tabpanel" aria-labelledby="solution-tab-ceisa" tabindex="0" data-solution-panel="ceisa" hidden>
                            <div class="solution-capabilities__intro">
                                <p>Host to Host</p>
                                <h3>Integrasi proses kepabeanan dengan CEISA 4.0</h3>
                                <span>Bantu pengguna mengelola dokumen dan data kepabeanan dari sistem MIU, mengurangi input berulang, serta memantau respons dokumen tanpa perlu berpindah-pindah proses.</span>
                            </div>
                            <ul class="solution-capabilities__features">
                                <li><span aria-hidden="true">✓</span><div><h4>Pembuatan dokumen BC 2.0 / BC 3.0</h4><p>Buat dokumen dengan mengunggah data entry melalui format Excel yang telah disiapkan.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Master data dan salin data</h4><p>Gunakan data referensi, salin data AJU beserta detailnya, atau gunakan kembali data barang untuk mengurangi input ulang.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Sinkronisasi kurs dan perhitungan tarif</h4><p>Sinkronkan kurs mata uang dan hitung tarif sesuai HS code detail barang saat menyusun draft dokumen.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Unduh respons dan dokumen PDF</h4><p>Tarik status respons, unduh PDF respons atau ekspor dokumen BUP/BUE, dan cetak dokumen tanpa membuka portal CEISA 4.0.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Perbaikan dan pembaruan dokumen</h4><p>Lakukan nota pembetulan (NOTUL) BC 3.0 atau ubah nomor AJU sesuai kebutuhan.</p></div></li>
                                <li><span aria-hidden="true">✓</span><div><h4>Sinkronisasi BC 1.1</h4><p>Sinkronkan data manifest BC 1.1 untuk melengkapi informasi pada saat pembuatan draft dokumen.</p></div></li>
                            </ul>
                        </section>
                    </div>
                </div>
            </section>

            <section id="ecosystem" class="bg-[#f4f4f5] px-5 py-12 sm:px-8 sm:py-16" aria-labelledby="ecosystem-title">
                <div class="mx-auto max-w-6xl">
                    <div class="grid gap-5 md:grid-cols-[1fr_0.72fr] md:items-end md:justify-between">
                        <div data-reveal="left">
                            <p class="mb-2 text-sm font-bold text-[#0871c4]">Ekosistem MIU</p>
                            <h2 id="ecosystem-title" class="text-2xl font-bold tracking-tight text-[#103e7d] sm:text-3xl">
                                Dipercaya oleh Bisnis Terbaik
                            </h2>
                        </div>
                        <p class="max-w-lg text-sm leading-relaxed text-slate-600 md:justify-self-end" data-reveal="right">
                            Diimplementasikan pada lini manufaktur berikat terdepan, logistik multinasional, dan konglomerasi industri Indonesia.
                        </p>
                    </div>

                    <ul class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3 lg:grid-cols-4" aria-label="Mitra dan klien">
                        <li data-reveal="up"><span class="flex min-h-12 items-center justify-center rounded-full border border-[#a9c9df] bg-[#d2edff] px-5 text-center text-sm font-medium text-slate-800 shadow-sm transition-all duration-300 ease-in-out hover:scale-105 hover:bg-[#bee5ff] hover:shadow-md">PT. Medan Tropical Canning</span></li>
                        <li data-reveal="up"><span class="flex min-h-12 items-center justify-center rounded-full border border-[#a9c9df] bg-[#d2edff] px-5 text-center text-sm font-medium text-slate-800 shadow-sm transition-all duration-300 ease-in-out hover:scale-105 hover:bg-[#bee5ff] hover:shadow-md">PT. Medan Tropical Canning</span></li>
                        <li data-reveal="up"><span class="flex min-h-12 items-center justify-center rounded-full border border-[#a9c9df] bg-[#d2edff] px-5 text-center text-sm font-medium text-slate-800 shadow-sm transition-all duration-300 ease-in-out hover:scale-105 hover:bg-[#bee5ff] hover:shadow-md">PT. Daisen Wood Frame</span></li>
                        <li class="sm:col-start-2 lg:col-start-auto" data-reveal="up"><span class="flex min-h-12 items-center justify-center rounded-full border border-[#a9c9df] bg-[#d2edff] px-5 text-center text-sm font-medium text-slate-800 shadow-sm transition-all duration-300 ease-in-out hover:scale-105 hover:bg-[#bee5ff] hover:shadow-md">PT. Xinfung Industry Indonesia</span></li>
                    </ul>
                </div>
            </section>

            <section class="bg-white px-5 py-12 sm:px-8 sm:py-16" aria-labelledby="testimonial-title">
                <div class="mx-auto max-w-6xl">
                    <p class="mb-1 text-sm font-bold text-[#0871c4]" data-reveal="up">Testimonial Eksekutif</p>
                    <h2 id="testimonial-title" class="max-w-3xl text-2xl font-bold leading-tight tracking-tight text-[#103e7d] sm:text-3xl" data-reveal="up">
                        Dukungan Nyata dari Para Pemimpin Industri
                    </h2>

                    <div class="mt-7 flex flex-col gap-5 sm:mt-8">
                        @forelse ($testimonials as $testimonial)
                            <article class="rounded-2xl border border-[#c6d8e4] bg-[#eff9ff] p-5 shadow-sm sm:p-7">
                                <div class="flex flex-wrap items-center gap-4">
                                    <div class="text-2xl leading-none text-amber-400" role="img" aria-label="{{ $testimonial->rating }} dari 5 bintang">{{ str_repeat('★', $testimonial->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></div>
                                    @if ($testimonial->product)<span class="text-sm font-medium text-slate-600">{{ $testimonial->product->title }}</span>@endif
                                </div>
                                <blockquote class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-700">“{{ $testimonial->content }}”</blockquote>
                                <p class="mt-3 font-semibold text-slate-900">{{ $testimonial->author->name }}</p>
                                @if ($testimonial->company)<p class="text-sm text-[#3984ff]">{{ $testimonial->company }}</p>@endif
                            </article>
                        @empty
                            <p class="rounded-xl border border-slate-200 bg-slate-50 p-5 text-slate-600">Belum ada testimoni yang diterbitkan.</p>
                        @endforelse
                    </div>

                    @auth
                        <form class="mt-8 grid max-w-2xl gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:p-7" action="{{ route('testimonials.store') }}" method="POST">
                            @csrf
                            <h3 class="text-xl font-bold text-slate-900">Bagikan pengalaman Anda</h3>
                            <label class="grid gap-1 text-sm font-medium" for="testimonial-product">Produk (opsional)
                                <select id="testimonial-product" name="product_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5">
                                    <option value="">Umum</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->title }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="grid gap-1 text-sm font-medium" for="testimonial-rating">Rating
                                <select id="testimonial-rating" name="rating" required class="rounded-lg border border-slate-300 bg-white px-3 py-2.5">
                                    @for ($rating = 5; $rating >= 1; $rating--)
                                        <option value="{{ $rating }}" @selected(old('rating', 5) == $rating)>{{ $rating }} dari 5</option>
                                    @endfor
                                </select>
                            </label>
                            <label class="grid gap-1 text-sm font-medium" for="testimonial-company">Perusahaan (opsional)
                                <input id="testimonial-company" name="company" value="{{ old('company') }}" maxlength="160" class="rounded-lg border border-slate-300 px-3 py-2.5">
                            </label>
                            <label class="grid gap-1 text-sm font-medium" for="testimonial-content">Testimoni
                                <textarea id="testimonial-content" name="content" rows="5" minlength="10" maxlength="2000" required class="rounded-lg border border-slate-300 px-3 py-2.5">{{ old('content') }}</textarea>
                            </label>
                            <p class="text-sm text-slate-500">Testimoni akan ditampilkan setelah ditinjau admin.</p>
                            <button class="w-fit rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white" type="submit">Kirim testimoni</button>
                        </form>
                    @else
                        <p class="mt-6 text-sm text-slate-600"><a class="font-semibold text-blue-700 underline" href="{{ route('login') }}">Masuk</a> atau <a class="font-semibold text-blue-700 underline" href="{{ route('register') }}">buat akun</a> untuk mengirim testimoni.</p>
                    @endauth

                    <div hidden class="hidden mt-7 flex flex-col gap-5 sm:mt-8">
                        <article class="rounded-2xl border border-[#c6d8e4] bg-[#eff9ff] p-5 shadow-sm transition-all duration-300 ease-in-out hover:border-[#8dbbda] hover:shadow-lg sm:p-7" data-reveal="left">
                            <div class="flex flex-wrap items-center gap-4">
                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('images/foto-mr-ck.png') }}" alt="Foto Mr. CK" width="40" height="40" loading="lazy">
                                <div class="flex gap-1 text-2xl leading-none text-[#e6e900]" role="img" aria-label="5 dari 5 bintang">
                                    <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                </div>
                            </div>
                            <blockquote class="mt-4 text-base leading-relaxed text-slate-700">
                                “Sistem IT Inventory MIU adalah penyelamat tim compliance kami. Rekonsiliasi dokumen BC 2.3 dan laporan mutasi barang jadi selalu akurat setiap hari secara real-time.”
                            </blockquote>
                            <p class="mt-3 font-semibold text-slate-900">Mr. CK</p>
                            <p class="text-sm text-[#3984ff]">VP Information Technology - Mitra Logistik Multinasional</p>
                        </article>

                        <article class="rounded-2xl border border-[#c6d8e4] bg-[#eff9ff] p-5 shadow-sm transition-all duration-300 ease-in-out hover:border-[#8dbbda] hover:shadow-lg sm:p-7" data-reveal="right">
                            <div class="flex flex-wrap items-center gap-4">
                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('images/foto-snoop-dog.png') }}" alt="Foto Snoop Dog" width="40" height="40" loading="lazy">
                                <div class="flex gap-1 text-2xl leading-none text-[#e6e900]" role="img" aria-label="5 dari 5 bintang">
                                    <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                </div>
                            </div>
                            <blockquote class="mt-4 text-base leading-relaxed text-slate-700">
                                “Dukungan tim technical support MIU luar biasa responsif saat integrasi API CEISA 4.0 Bea Cukai versi terbaru. Sangat kami rekomendasikan untuk Kawasan Berikat.”
                            </blockquote>
                            <p class="mt-3 font-semibold text-slate-900">Snoop Dog</p>
                            <p class="text-sm text-[#3984ff]">Head of Logistics &amp; Customs - Manufaktur Surabaya</p>
                        </article>

                        <article class="rounded-2xl border border-[#c6d8e4] bg-[#eff9ff] p-5 shadow-sm transition-all duration-300 ease-in-out hover:border-[#8dbbda] hover:shadow-lg sm:p-7" data-reveal="left">
                            <div class="flex flex-wrap items-center gap-4">
                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('images/foto-napoleon.png') }}" alt="Foto Napoleon" width="40" height="40" loading="lazy">
                                <div class="flex gap-1 text-2xl leading-none text-[#e6e900]" role="img" aria-label="5 dari 5 bintang">
                                    <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                </div>
                            </div>
                            <blockquote class="mt-4 text-base leading-relaxed text-slate-700">
                                “Sejak migrasi ke MIU, audit tahunan Bea Cukai kami selesai dalam dua jam tanpa ada selisih konversi bahan baku. Integrasi CEISA 4.0 sangat mulus dan stabil.”
                            </blockquote>
                            <p class="mt-3 font-semibold text-slate-900">Napoleon</p>
                            <p class="text-sm text-[#3984ff]">GM Supply Chain - Kawasan Berikat Prancis</p>
                        </article>
                    </div>
                </div>
            </section>
        </main>
        <x-footer />
        <x-floating-contact />
    </body>
</html>
