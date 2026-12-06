<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\StockStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@mirasatolye.com'],
            [
                'name' => 'Atölye Yöneticisi',
                'password' => Hash::make('password'),
            ]
        );

        $defaults = [
            'brand_name' => 'Miras Atölye',
            'brand_tagline' => 'Tespih & Koleksiyon Kataloğu',
            'announcement_text' => 'Atölyeden seçilmiş tespih, koleksiyon objesi ve yasal koleksiyon bıçakları',
            'whatsapp_phone' => '905320000000',
            'whatsapp_display' => '+90 532 000 00 00',
            'whatsapp_template' => 'Merhaba, "{name}" (Ürün Kodu: {code}) hakkında bilgi almak istiyorum.',
            'footer_about' => 'Usta işi tespihler, nadir koleksiyon objeleri ve yasal mevzuata uygun el yapımı koleksiyon bıçakları kataloğu.',
            'legal_notice' => 'Koleksiyon bıçakları yalnızca yasal mevzuat sınırları dâhilinde sergileme ve koleksiyon amaçlı sunulmaktadır.',
        ];

        foreach ($defaults as $key => $value) {
            Setting::setValue($key, $value);
        }

        $tespih = Category::query()->updateOrCreate(
            ['slug' => 'tespihler'],
            [
                'name' => 'Tespihler',
                'description' => 'Sıkma kehribar, doğal Baltık damla kehribar, kuka ve Erzurum oltu taşı usta işi tespihler.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $bicak = Category::query()->updateOrCreate(
            ['slug' => 'koleksiyon-bicaklari'],
            [
                'name' => 'Koleksiyon Bıçakları',
                'description' => 'Yasal mevzuata uygun el dövmesi kamp, vitrin ve geleneksel katlanır koleksiyon çakıları.',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $obje = Category::query()->updateOrCreate(
            ['slug' => 'koleksiyon-objeleri'],
            [
                'name' => 'Koleksiyon Objeleri',
                'description' => 'Masif pirinç, abanoz ve deri işçiliğiyle üretilmiş zamansız koleksiyon ve masa objeleri.',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        $items = [
            [
                'category_id' => $tespih->id,
                'name' => 'Sıkma Ateş Kehribar Usta İşi Tespih',
                'slug' => 'sikma-ates-kehribar-usta-isi-tespih',
                'code' => 'TSP-104',
                'material' => 'Ateş Kehribar',
                'dimensions' => '9 × 11 mm (Küre Kesim)',
                'description' => 'Koyu vişne-bal tonlarında, gün ışığında derin yarı saydamlık veren el tornası sıkma ateş kehribar tespih. Uzun çekimlerde elde sıcak ve akıcı bir his bırakır; eskitme 925 ayar gümüş püskül ile tamamlanmıştır.',
                'price' => 4850,
                'show_price' => true,
                'stock_status' => StockStatus::InStock,
                'is_featured' => true,
                'is_new' => true,
                'is_legal_collector_item' => false,
                'sort_order' => 1,
                'images' => ['products/kehribar.jpg', 'products/kehribar_detay.jpg'],
                'attributes' => [
                    ['Malzeme', 'Sıkma Ateş Kehribar'],
                    ['Habbe Ölçüsü', '9 × 11 mm (Küre Kesim)'],
                    ['Toplam Uzunluk', '34 cm (İmame + Püskül dâhil)'],
                    ['Püskül', '925 Ayar Eskitme Gümüş'],
                    ['İşçilik', 'El Tornası, Tekil Parça'],
                ],
            ],
            [
                'category_id' => $bicak->id,
                'name' => 'Şam Çeliği & Ceviz Kabzalı Koleksiyon Çakısı',
                'slug' => 'sam-celigi-ceviz-kabzali-koleksiyon-cakisi',
                'code' => 'BCK-204',
                'material' => 'Şam Çeliği',
                'dimensions' => 'Namlu 8,2 cm / Kapalı 10,8 cm',
                'description' => 'Katmanlı Şam çeliği namlusu, doğal yağ ile korunmuş Türk cevizi kabzası ve eskitme pirinç balçak detaylarıyla el işçiliği katlanır koleksiyon çakısı. Dengeli açılım mekanizması ve temiz sırt hattı ile vitrin ve koleksiyon için uygundur.',
                'price' => 7400,
                'show_price' => true,
                'stock_status' => StockStatus::InStock,
                'is_featured' => true,
                'is_new' => true,
                'is_legal_collector_item' => true,
                'sort_order' => 2,
                'images' => ['products/caki.jpg', 'products/caki_detay.jpg'],
                'attributes' => [
                    ['Namlu Çeliği', '1095 / 15N20 Katmanlı Şam Çeliği'],
                    ['Kabza Malzemesi', 'Yağlanmış Türk Cevizi & Pirinç Pim'],
                    ['Namlu Uzunluğu', '8,2 cm'],
                    ['Kapalı Uzunluk', '10,8 cm'],
                    ['Mekanizma', 'Sırt Yaylı Klasik Katlanır (Slipjoint)'],
                ],
            ],
            [
                'category_id' => $tespih->id,
                'name' => 'Kuka Ağacı 33’lü Kapsül Kesim Tespih',
                'slug' => 'kuka-agaci-33lu-kapsul-kesim-tespih',
                'code' => 'TSP-118',
                'material' => 'Kuka Ağacı',
                'dimensions' => '7,5 × 11 mm (Kapsül Kesim)',
                'description' => 'Doğal kuka meyvesinden özenle tornalanmış, kullanıldıkça rengi koyulaşan ve doğal parlaklık kazanan klasik kapsül kesim tespih. Oksitlenmiş gümüş kazaz püskül eşlik eder.',
                'price' => 2350,
                'show_price' => true,
                'stock_status' => StockStatus::InStock,
                'is_featured' => false,
                'is_new' => false,
                'is_legal_collector_item' => false,
                'sort_order' => 3,
                'images' => ['products/kuka.jpg', 'products/kuka_detay.jpg'],
                'attributes' => [
                    ['Malzeme', 'Doğal Kuka Ağacı'],
                    ['Habbe Ölçüsü', '7,5 × 11 mm (Kapsül Kesim)'],
                    ['Toplam Uzunluk', '32 cm'],
                    ['Püskül', 'Oksitli Gümüş Kazaz Örgü'],
                    ['İşçilik', 'Geleneksel Atölye Tornası'],
                ],
            ],
            [
                'category_id' => $tespih->id,
                'name' => 'Erzurum Oltu Taşı Gümüş Çakımlı Tespih',
                'slug' => 'erzurum-oltu-tasi-gumus-cakimli-tespih',
                'code' => 'TSP-127',
                'material' => 'Oltu Taşı',
                'dimensions' => '8,5 mm (Küre Kesim)',
                'description' => 'Birinci sınıf Erzurum Oltu taşından işlenmiş, habbelerinde ince gümüş nokta çakım işçiliği bulunan özel koleksiyon tespihi. Hafifliği ve parlak siyah dokusuyla öne çıkar.',
                'price' => null,
                'show_price' => false,
                'stock_status' => StockStatus::InStock,
                'is_featured' => true,
                'is_new' => false,
                'is_legal_collector_item' => false,
                'sort_order' => 4,
                'images' => ['products/oltu.jpg', 'products/oltu_detay.jpg'],
                'attributes' => [
                    ['Malzeme', 'Hakiki Erzurum Oltu Taşı'],
                    ['Habbe Ölçüsü', '8,5 mm (Küre Kesim)'],
                    ['Toplam Uzunluk', '33,5 cm'],
                    ['Püskül', 'El Örgüsü 925 Ayar Gümüş Kamçı'],
                    ['Süsleme', 'İnce Gümüş Çakım İşçiliği'],
                ],
            ],
            [
                'category_id' => $bicak->id,
                'name' => 'El Dövmesi N690 Zeytin Ağacı Kamp & Koleksiyon Bıçağı',
                'slug' => 'el-dovmesi-n690-zeytin-agaci-koleksiyon-bicagi',
                'code' => 'BCK-211',
                'material' => 'N690 Çelik',
                'dimensions' => 'Namlu 10,5 cm / Toplam 22 cm',
                'description' => 'Saten yüzeyli Böhler N690 paslanmaz çelik, bronz koruyucu balçak ve damarlı zeytin ağacı kabzayla üretilmiş el yapımı doğa ve koleksiyon bıçağı. El dikişi bitkisel tabaklanmış deri kılıfıyla birlikte sunulur.',
                'price' => 6200,
                'show_price' => true,
                'stock_status' => StockStatus::InStock,
                'is_featured' => true,
                'is_new' => false,
                'is_legal_collector_item' => true,
                'sort_order' => 5,
                'images' => ['products/bicak.jpg', 'products/bicak_detay.jpg'],
                'attributes' => [
                    ['Namlu Çeliği', 'Böhler N690 Paslanmaz (60 HRC)'],
                    ['Kabza Malzemesi', 'Stabilize Zeytin Ağacı & Bronz Balçak'],
                    ['Namlu Uzunluğu', '10,5 cm'],
                    ['Toplam Uzunluk', '22 cm'],
                    ['Kılıf', 'El Dikişi Vaketa Deri Kılıf'],
                ],
            ],
            [
                'category_id' => $obje->id,
                'name' => 'Eskitme Pirinç & Abanoz Cep Pusulası',
                'slug' => 'eskitme-pirinc-abanoz-cep-pusulasi',
                'code' => 'KLK-305',
                'material' => 'Pirinç & Abanoz',
                'dimensions' => 'Çap 52 mm / Kalınlık 16 mm',
                'description' => 'Doğal patinalı masif pirinç gövde ve koyu abanoz detaylarla hazırlanmış kapaklı koleksiyon cep pusulası. El dikişi küçük deri kesesiyle çalışma masası veya koleksiyon vitrinleri için zamansız bir parçadır.',
                'price' => 3900,
                'show_price' => true,
                'stock_status' => StockStatus::InStock,
                'is_featured' => false,
                'is_new' => true,
                'is_legal_collector_item' => false,
                'sort_order' => 6,
                'images' => ['products/koleksiyon.jpg', 'products/koleksiyon_detay.jpg'],
                'attributes' => [
                    ['Malzeme', 'Masif Eskitme Pirinç & Abanoz'],
                    ['Çap', '52 mm'],
                    ['Kalınlık', '16 mm'],
                    ['Aksesuar', 'El Dikişi Deri Koruma Kesesi'],
                    ['Kondisyon', 'Atölye Üretimi, Yeni'],
                ],
            ],
            [
                'category_id' => $tespih->id,
                'name' => 'Baltık Damla Kehribar Arpa Kesim Tespih',
                'slug' => 'baltik-damla-kehribar-arpa-kesim-tespih',
                'code' => 'TSP-134',
                'material' => 'Damla Kehribar',
                'dimensions' => '8 × 10,5 mm (Arpa Kesim)',
                'description' => 'Doğal Baltık damla kehribarından, taş içi doğal dokusu korunarak işlenmiş bal sarısı arpa kesim tespih. Her habbe kendine özgü doğal damar ve ışık kırılımı taşır.',
                'price' => null,
                'show_price' => false,
                'stock_status' => StockStatus::Reserved,
                'is_featured' => false,
                'is_new' => false,
                'is_legal_collector_item' => false,
                'sort_order' => 7,
                'images' => ['products/damla.jpg', 'products/damla_detay.jpg'],
                'attributes' => [
                    ['Malzeme', 'Doğal Baltık Damla Kehribar'],
                    ['Habbe Ölçüsü', '8 × 10,5 mm (Arpa Kesim)'],
                    ['Ağırlık', '21,4 gr'],
                    ['Püskül', 'Doğal İpek Püskül'],
                    ['Kayıt', 'Atölye Orijinallik Kaydı'],
                ],
            ],
            [
                'category_id' => $bicak->id,
                'name' => 'Geyik Boynuzu Saplı Klasik Katlanır Çakı',
                'slug' => 'geyik-boynuzu-sapli-klasik-katlanir-caki',
                'code' => 'BCK-219',
                'material' => 'Karbon Çelik',
                'dimensions' => 'Namlu 7,8 cm / Kapalı 10,4 cm',
                'description' => 'Doğal dokulu geyik boynuzu kabza, fırçalanmış karbon çelik namlu ve eskitme pirinç başlıklarla geleneksel formda elde yapılmış katlanır koleksiyon çakısı.',
                'price' => 5450,
                'show_price' => true,
                'stock_status' => StockStatus::InStock,
                'is_featured' => false,
                'is_new' => false,
                'is_legal_collector_item' => true,
                'sort_order' => 8,
                'images' => ['products/boynuz.jpg', 'products/boynuz_detay.jpg'],
                'attributes' => [
                    ['Namlu Çeliği', 'Fırçalanmış Karbon Çelik'],
                    ['Kabza Malzemesi', 'Doğal Geyik Boynuzu & Eskitme Pirinç'],
                    ['Namlu Uzunluğu', '7,8 cm'],
                    ['Kapalı Uzunluk', '10,4 cm'],
                    ['Ağırlık', '94 gr'],
                ],
            ],
        ];

        foreach ($items as $item) {
            $images = $item['images'];
            $attrs = $item['attributes'];
            unset($item['images'], $item['attributes']);

            $product = Product::query()->updateOrCreate(
                ['code' => $item['code']],
                $item
            );

            $product->images()->delete();
            foreach ($images as $index => $path) {
                $product->images()->create([
                    'path' => $path,
                    'alt' => $index === 0 ? $product->name : $product->name.' — Detay',
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }

            $product->attributesList()->delete();
            foreach ($attrs as $index => [$label, $value]) {
                $product->attributesList()->create([
                    'label' => $label,
                    'value' => $value,
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
