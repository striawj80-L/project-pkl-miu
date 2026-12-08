<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_and_testimonial_page_renders_assets_and_contact_links(): void
    {
        $this->seed(ProductSeeder::class);

        $response = $this->get(route('product'));

        $response
            ->assertOk()
            ->assertSee('Pilihan Solusi Sesuai Kebutuhan Pabrik')
            ->assertSee('Dukungan Nyata dari Para Pemimpin Industri')
            ->assertSee('site-nav__links', false)
            ->assertSee('aria-controls="about-submenu"', false)
            ->assertSee('Our Timeline')
            ->assertSee('Capabilities')
            ->assertSee(route('home').'#faq-title', false)
            ->assertSee('All Product')
            ->assertSee(route('products.show', 'cn-app'), false)
            ->assertSee(route('about').'#commitment', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('data-product-select="inventory"', false)
            ->assertSee('data-product-select="cn-app"', false)
            ->assertSee('data-product-select="internal-app"', false)
            ->assertSee('data-reveal="up"', false)
            ->assertSee('product-details-inventory-title', false)
            ->assertSee('product-details-cn-app-title', false)
            ->assertSee('product-details-internal-app-title', false)
            ->assertSee('Optimalkan Operasional Internal dengan Aplikasi yang Terintegrasi dan Efisien')
            ->assertSee('site-footer', false)
            ->assertSee('href="mailto:ptmitrainovasinggul@yahoo.com"', false)
            ->assertSee('Centralized Data Management')
            ->assertSee('Smart Workflow Automation')
            ->assertSee('product-details__showcase-layout', false)
            ->assertSee('class="product-details__demo"', false)
            ->assertSee('alt="Demo animasi IT Inventory MIU"', false)
            ->assertSee(asset('Video/Demo IT Inventory.gif'), false)
            ->assertSee('class="product-details__image"', false)
            ->assertSee('alt="Tampilan aplikasi Basic Internal App MIU"', false)
            ->assertSee(asset('images/basic-internal-app.webp'), false)
            ->assertSee(asset('images/ant-design_truck-outlined.png'), false)
            ->assertSee(asset('images/fa-solid_warehouse.png'), false)
            ->assertSee(asset('images/fluent-emoji-high-contrast_label.png'), false)
            ->assertSee(asset('images/foto-mr-ck.png'), false)
            ->assertSee(asset('images/foto-snoop-dog.png'), false)
            ->assertSee(asset('images/foto-napoleon.png'), false)
            ->assertSee('aria-label="Product"', false)
            ->assertSee(route('products.show', 'inventory'), false)
            ->assertSee(route('products.show', 'cn-app'), false)
            ->assertSee(route('products.show', 'internal-app'), false)
            ->assertSee('Fitur untuk Setiap Proses Bisnis')
            ->assertSee('role="tablist"', false)
            ->assertSee('data-solution-tab="purchasing"', false)
            ->assertSee('data-solution-tab="production"', false)
            ->assertSee('data-solution-tab="sales"', false)
            ->assertSee('data-solution-tab="ceisa"', false)
            ->assertSee('Purchase Advice untuk minyak')
            ->assertSee('Penyesuaian harga dan retur')
            ->assertSee('Byprod SB')
            ->assertSee('Work Order sebagai acuan penjualan')
            ->assertSee('Packing list lokal dan ekspor')
            ->assertSee('Sales Receipt')
            ->assertSee('Pembuatan dokumen BC 2.0 / BC 3.0')
            ->assertSee('Sinkronisasi BC 1.1')
            ->assertSee('id="ecosystem"', false)
            ->assertSee(route('about'), false)
            ->assertSee(route('contact'), false);
    }
}
