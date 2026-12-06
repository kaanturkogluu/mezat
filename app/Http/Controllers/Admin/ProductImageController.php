<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function setPrimary(ProductImage $image): RedirectResponse
    {
        $product = $image->product;

        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('status', 'Kapak fotoğrafı güncellendi.');
    }

    public function destroy(ProductImage $image): RedirectResponse
    {
        $product = $image->product;
        $wasPrimary = $image->is_primary;

        if (Storage::disk('uploads')->exists($image->path)) {
            Storage::disk('uploads')->delete($image->path);
        }

        $image->delete();

        if ($wasPrimary) {
            $nextImage = $product->images()->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('status', 'Fotoğraf silindi.');
    }
}
