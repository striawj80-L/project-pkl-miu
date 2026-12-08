<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'slug' => 'inventory',
                'title' => 'IT Inventory (ERP)',
                'description' => 'Pengembangan perangkat lunak dan manajemen inventaris IT untuk pertumbuhan bisnis Anda.',
                'details' => 'Satu dashboard untuk mengelola data perusahaan pengguna fasilitas. IT Inventory App dari MIU memetakan seluruh siklus aset: dari pengadaan, penempatan, peminjaman, hingga disposisi. Mendukung multi-location, barcode/QR, dan integrasi ke ERP/HR. Real-time, akurat, siap audit.'."\n\n".'Centralized Data Management'."\n".'Seluruh data mulai dari absensi, gudang, hingga laporan tersimpan aman di satu dashboard terpusat. Akses cepat, data konsisten, dan keputusan bisa diambil lebih cepat dengan analitik real-time.'."\n\n".'Smart Workflow Automation'."\n".'Hilangkan proses manual dan spreadsheet yang membingungkan. Sistem mengotomatisasi approval, notifikasi, serta pelaporan agar tim dapat fokus pada pekerjaan strategis.',
                'image_path' => 'Video/Demo IT Inventory.gif',
                'sort_order' => 1,
            ],
            [
                'slug' => 'cn-app',
                'title' => 'CN APP',
                'description' => 'Aplikasi digital untuk pembuatan dan pengelolaan e-consignment note (resi digital).',
                'details' => 'Satu platform untuk pencatatan, validasi, dan pelacakan e-Consignment Note lebih cepat, akurat, dan terstandardisasi lintas divisi. CN App membantu tim operasional, warehouse, dan compliance bekerja di jalur yang sama.'."\n\n".'Dokumen Pengiriman Digital'."\n".'Buat dan kelola e-Consignment Note dalam satu alur digital agar pencatatan serta pencarian dokumen lebih praktis.'."\n\n".'Validasi & Integrasi'."\n".'Dukung validasi proses dan integrasi CEISA 4.0 serta ERP/WMS agar aliran data operasional tetap konsisten.',
                'image_path' => 'images/home-cn-app.png',
                'sort_order' => 2,
            ],
            [
                'slug' => 'internal-app',
                'title' => 'Basic Internal App',
                'description' => 'Platform yang dirancang untuk mendigitalisasi proses internal perusahaan dan memberikan efisiensi dalam operasional.',
                'details' => 'Aplikasi internal yang dirancang mengikuti kebutuhan perusahaan untuk membantu koordinasi antar divisi, mempercepat persetujuan, dan meningkatkan transparansi kerja.'."\n\n".'Warehouse & Fulfillment Sync'."\n".'Automasi pembaruan status di WMS saat resi dibuat atau diubah, membantu mengurangi mismatch antara fisik dan dokumen, sehingga status barang dan dokumen selalu sinkron.'."\n\n".'Logistics Management & Tracking'."\n".'Generate e-consignment lengkap dengan label dan QR. Pantau pergerakan barang end-to-end secara real-time.',
                'image_path' => 'images/basic-internal-app.webp',
                'sort_order' => 3,
            ],
        ];

        foreach ($products as $product) {
            $record = Product::query()->where('slug', $product['slug'])->first()
                ?? Product::query()->where('title', $product['title'])->first()
                ?? new Product;

            $record->fill([
                ...$product,
                'stock' => 0,
                'is_published' => true,
            ])->save();
        }
    }
}
