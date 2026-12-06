<?php

namespace App\Models;

use App\StockStatus;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'code',
        'material',
        'dimensions',
        'description',
        'price',
        'show_price',
        'stock_status',
        'is_featured',
        'is_new',
        'is_legal_collector_item',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'show_price' => 'boolean',
            'stock_status' => StockStatus::class,
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_legal_collector_item' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasOne<ProductImage, $this>
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasMany<ProductAttribute, $this>
     */
    public function attributesList(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function formattedPrice(): ?string
    {
        if (! $this->show_price || $this->price === null) {
            return null;
        }

        $numeric = (float) $this->price;
        $decimals = fmod($numeric, 1.0) === 0.0 ? 0 : 2;

        return '₺'.number_format($numeric, $decimals, ',', '.');
    }

    public function primaryImageUrl(): ?string
    {
        if ($this->relationLoaded('primaryImage') && $this->primaryImage) {
            return $this->primaryImage->url();
        }

        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            return $this->images->first()->url();
        }

        return $this->primaryImage()->first()?->url();
    }

    public function whatsappMessage(?string $template = null): string
    {
        $template ??= Setting::getValue(
            'whatsapp_template',
            'Merhaba, "{name}" (Ürün Kodu: {code}) hakkında bilgi almak istiyorum.'
        );

        return str_replace(
            ['{name}', '{code}'],
            [$this->name, $this->code],
            (string) $template
        );
    }

    public function whatsappUrl(?string $phone = null, ?string $template = null): string
    {
        $rawPhone = $phone ?? (string) Setting::getValue('whatsapp_phone', '905320000000');
        $cleanPhone = preg_replace('/\D+/', '', $rawPhone) ?: '905320000000';

        return 'https://wa.me/'.$cleanPhone.'?text='.rawurlencode($this->whatsappMessage($template));
    }
}
