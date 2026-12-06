<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\StockStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_lists_products_with_optional_price_badges_and_whatsapp_links(): void
    {
        Setting::setValue('whatsapp_phone', '905321112233');

        $category = Category::factory()->create(['name' => 'Tespihler', 'slug' => 'tespihler']);

        $priced = Product::factory()->featured()->newArrival()->create([
            'category_id' => $category->id,
            'name' => 'Ateş Kehribar Tespih',
            'code' => 'TSP-101',
            'material' => 'Ateş Kehribar',
            'price' => 4500,
            'show_price' => true,
        ]);

        $hiddenPrice = Product::factory()->hiddenPrice()->reserved()->create([
            'category_id' => $category->id,
            'name' => 'Özel Oltu Tespih',
            'code' => 'TSP-102',
            'material' => 'Oltu Taşı',
            'price' => 8900,
            'show_price' => false,
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk()
            ->assertSee('Ateş Kehribar Tespih')
            ->assertSee('TSP-101')
            ->assertSee('₺4.500')
            ->assertSee('Özel Oltu Tespih')
            ->assertSee('TSP-102')
            ->assertSee('Fiyat için bilgi alın')
            ->assertDontSee('₺8.900')
            ->assertSee($priced->whatsappUrl(), false)
            ->assertSee($hiddenPrice->whatsappUrl(), false);
    }

    public function test_catalog_supports_category_material_tag_and_search_filtering(): void
    {
        $tespih = Category::factory()->create(['name' => 'Tespihler', 'slug' => 'tespihler']);
        $bicak = Category::factory()->create(['name' => 'Koleksiyon Bıçakları', 'slug' => 'koleksiyon-bicaklari']);

        Product::factory()->newArrival()->create([
            'category_id' => $tespih->id,
            'name' => 'Kuka Tespih',
            'code' => 'TSP-201',
            'material' => 'Kuka Ağacı',
            'stock_status' => StockStatus::InStock,
        ]);

        Product::factory()->featured()->outOfStock()->create([
            'category_id' => $bicak->id,
            'name' => 'Şam Çeliği Çakı',
            'code' => 'BCK-301',
            'material' => 'Şam Çeliği',
        ]);

        $this->get(route('catalog.index', ['kategori' => 'koleksiyon-bicaklari']))
            ->assertOk()
            ->assertSee('BCK-301')
            ->assertDontSee('TSP-201');

        $this->get(route('catalog.index', ['ara' => 'TSP-201']))
            ->assertOk()
            ->assertSee('Kuka Tespih')
            ->assertDontSee('Şam Çeliği Çakı');

        $this->get(route('catalog.index', ['malzeme' => 'Şam Çeliği']))
            ->assertOk()
            ->assertSee('BCK-301')
            ->assertDontSee('TSP-201');

        $this->get(route('catalog.index', ['ozellik' => 'stokta']))
            ->assertOk()
            ->assertSee('TSP-201')
            ->assertDontSee('BCK-301');
    }

    public function test_product_detail_displays_gallery_specs_legal_note_and_whatsapp_message(): void
    {
        Setting::setValue('whatsapp_phone', '905329998877');
        Setting::setValue('whatsapp_template', 'Merhaba, "{name}" (Ürün Kodu: {code}) hakkında bilgi almak istiyorum.');

        $category = Category::factory()->create(['name' => 'Koleksiyon Bıçakları', 'slug' => 'koleksiyon-bicaklari']);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Şam Çeliği Katlanır Çakı',
            'slug' => 'sam-celigi-katlanir-caki',
            'code' => 'BCK-404',
            'material' => 'Şam Çeliği',
            'dimensions' => 'Namlu 8 cm',
            'description' => 'El işçiliği koleksiyon parçası.',
            'is_legal_collector_item' => true,
        ]);

        $product->images()->create(['path' => 'products/sample1.jpg', 'is_primary' => true, 'sort_order' => 0]);
        $product->images()->create(['path' => 'products/sample2.jpg', 'is_primary' => false, 'sort_order' => 1]);
        $product->attributesList()->create(['label' => 'Kabza', 'value' => 'Türk Cevizi', 'sort_order' => 0]);

        $response = $this->get(route('catalog.show', $product));

        $response->assertOk()
            ->assertSee('Şam Çeliği Katlanır Çakı')
            ->assertSee('BCK-404')
            ->assertSee('Türk Cevizi')
            ->assertSee('Namlu 8 cm')
            ->assertSee('yalnızca koleksiyon, sergileme ve hobi amaçlı')
            ->assertSee('data-lightbox', false)
            ->assertSee('https://wa.me/905329998877?text=', false)
            ->assertSee(rawurlencode('BCK-404'), false);
    }
}
