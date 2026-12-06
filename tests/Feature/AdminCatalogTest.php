<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\StockStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function tinyPngFile(string $name = 'photo.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, (string) $pngBytes);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_create_edit_quick_toggle_and_delete_product_with_images(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Tespihler']);

        $storeResponse = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Damla Kehribar Tespih',
            'code' => 'tsp-501',
            'material' => 'Damla Kehribar',
            'dimensions' => '8 × 10 mm',
            'description' => 'Doğal Baltık damla kehribar.',
            'price' => '5250',
            'show_price' => '1',
            'stock_status' => StockStatus::InStock->value,
            'is_featured' => '1',
            'is_new' => '1',
            'attr_labels' => ['Püskül', 'Ağırlık'],
            'attr_values' => ['İpek', '22 gr'],
            'images' => [
                $this->tinyPngFile('first.png'),
                $this->tinyPngFile('second.png'),
            ],
        ]);

        $product = Product::query()->where('code', 'TSP-501')->firstOrFail();
        $storeResponse->assertRedirect(route('admin.products.edit', $product));

        $this->assertCount(2, $product->images);
        $this->assertCount(2, $product->attributesList);
        $this->assertTrue($product->images->first()->is_primary);
        Storage::disk('uploads')->assertExists($product->images->first()->path);

        // Quick toggle price visibility & stock status
        $this->actingAs($admin)->patch(route('admin.products.quick', $product), [
            'field' => 'show_price',
        ])->assertRedirect();

        $this->actingAs($admin)->patch(route('admin.products.quick', $product), [
            'field' => 'stock_status',
            'value' => StockStatus::Reserved->value,
        ])->assertRedirect();

        $product->refresh();
        $this->assertFalse($product->show_price);
        $this->assertSame(StockStatus::Reserved, $product->stock_status);

        // Set second image as primary & delete first
        $secondImage = $product->images()->where('is_primary', false)->firstOrFail();
        $firstImage = $product->images()->where('is_primary', true)->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.images.primary', $secondImage))->assertRedirect();
        $this->assertTrue($secondImage->fresh()->is_primary);

        $firstPath = $firstImage->path;
        $this->actingAs($admin)->delete(route('admin.images.destroy', $firstImage))->assertRedirect();
        Storage::disk('uploads')->assertMissing($firstPath);

        // Delete product & verify remaining image removed
        $secondPath = $secondImage->path;
        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('uploads')->assertMissing($secondPath);
    }

    public function test_admin_can_manage_categories_and_cannot_delete_non_empty_category(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Özel Koleksiyon',
            'description' => 'Seçkin parçalar',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Özel Koleksiyon')->firstOrFail();
        $product = Product::factory()->create(['category_id' => $category->id]);

        // Cannot delete while products exist
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Deleting after product removed succeeds
        $product->delete();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_update_whatsapp_and_brand_settings(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'brand_name' => 'Anadolu Zanaat',
            'brand_tagline' => 'El Yapımı Seçki',
            'announcement_text' => 'Yeni sezon parçaları eklendi',
            'whatsapp_phone' => '905554443322',
            'whatsapp_display' => '+90 555 444 33 22',
            'whatsapp_template' => 'Selam, {code} kodlu {name} duruyor mu?',
            'footer_about' => 'Atölye seçkisi.',
            'legal_notice' => 'Yasal koleksiyon bildirimi.',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('Anadolu Zanaat', Setting::getValue('brand_name'));

        $product = Product::factory()->create(['name' => 'Kuka', 'code' => 'TSP-777']);
        $this->assertStringContainsString('https://wa.me/905554443322?text=', $product->whatsappUrl());
        $this->assertSame('Selam, TSP-777 kodlu Kuka duruyor mu?', $product->whatsappMessage());
    }
}
