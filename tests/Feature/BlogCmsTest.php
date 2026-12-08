<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_creates_a_regular_user_and_authenticates_them(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'Pembaca MIU',
            'email' => 'reader@example.test',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ])->assertRedirect(route('product'));

        $user = User::where('email', 'reader@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertNotSame('strong-password', $user->password);
    }

    public function test_login_authenticates_a_user_and_invalid_login_reopens_the_footer_dialog(): void
    {
        $user = User::factory()->create(['password' => 'strong-password']);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'strong-password',
        ])->assertRedirect(route('product'));

        $this->assertAuthenticatedAs($user);

        auth()->logout();

        $this->from(route('home'))
            ->post(route('login.submit'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('auth');

        $this->get(route('home'))
            ->assertSee('data-login-autopen', false)
            ->assertSee('Email atau password tidak sesuai.');
    }

    public function test_only_admins_can_create_update_and_delete_products(): void
    {
        $regularUser = User::factory()->create();

        $this->actingAs($regularUser)
            ->get(route('admin.products.index'))
            ->assertForbidden();

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'title' => 'Solusi Baru',
                'slug' => 'solusi-baru',
                'description' => 'Deskripsi solusi baru untuk operasional bisnis.',
                'details' => 'Rincian produk.',
                'image_path' => null,
                'stock' => 0,
                'sort_order' => 4,
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'solusi-baru')->firstOrFail();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'is_published' => true]);

        $this->put(route('admin.products.update', $product), [
            'title' => 'Solusi Diperbarui',
            'slug' => 'solusi-diperbarui',
            'description' => 'Deskripsi terbaru untuk solusi bisnis.',
            'details' => '',
            'stock' => 0,
            'sort_order' => 1,
            'is_published' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'slug' => 'solusi-diperbarui']);

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_manages_blog_posts_and_public_pages_only_show_published_posts(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.blog.store'), [
                'title' => 'Panduan Digitalisasi',
                'slug' => 'panduan-digitalisasi',
                'excerpt' => 'Ringkasan artikel.',
                'content' => 'Isi artikel edukasi MIU.',
                'is_published' => 0,
            ])
            ->assertRedirect(route('admin.blog.index'));

        $post = BlogPost::where('slug', 'panduan-digitalisasi')->firstOrFail();
        $this->assertSame($admin->id, $post->user_id);
        $this->get(route('blog.index'))->assertDontSee('Panduan Digitalisasi');
        $this->get(route('blog.show', $post->slug))->assertNotFound();

        $this->put(route('admin.blog.update', $post), [
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'content' => 'Isi artikel edukasi MIU.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.blog.index'));

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Panduan Digitalisasi');
        $this->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('Isi artikel edukasi MIU.');

        $this->delete(route('admin.blog.destroy', $post))
            ->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
    }

    public function test_authenticated_users_submit_testimonials_for_admin_approval(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'title' => 'Produk Publik',
            'slug' => 'produk-publik',
            'description' => 'Produk yang tampil untuk pengunjung.',
            'stock' => 0,
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->post(route('testimonials.store'), [
                'product_id' => $product->id,
                'rating' => 5,
                'content' => 'Layanan dan aplikasinya membantu pekerjaan kami.',
                'company' => 'Contoh Perusahaan',
            ])
            ->assertRedirect(route('product'));

        $testimonial = Testimonial::firstOrFail();
        $this->assertSame('pending', $testimonial->status);
        $this->get(route('product'))->assertDontSee('Layanan dan aplikasinya membantu pekerjaan kami.');

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.testimonials.update', $testimonial), ['status' => 'approved'])
            ->assertRedirect(route('admin.testimonials.index'));

        $this->get(route('product'))
            ->assertOk()
            ->assertSee('Layanan dan aplikasinya membantu pekerjaan kami.')
            ->assertSee('Contoh Perusahaan');
    }

    public function test_published_products_are_loaded_from_the_database_and_hidden_products_are_not_public(): void
    {
        Product::create([
            'title' => 'Produk Tampil',
            'slug' => 'produk-tampil',
            'description' => 'Deskripsi produk yang tampil.',
            'stock' => 0,
            'is_published' => true,
        ]);
        Product::create([
            'title' => 'Produk Draft',
            'slug' => 'produk-draft',
            'description' => 'Deskripsi produk draft.',
            'stock' => 0,
            'is_published' => false,
        ]);

        $this->get(route('product'))
            ->assertOk()
            ->assertSee('Produk Tampil')
            ->assertDontSee('Produk Draft');
        $this->get(route('products.show', 'produk-draft'))->assertNotFound();
        $this->get(route('products.show', 'produk-tampil'))->assertOk();
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }
}
