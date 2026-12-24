<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PropertyAd extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'badge',
        'aspect_ratio',
        'image_path',
        'price_text',
        'perches',
        'beds',
        'baths',
        'location',
        'google_maps_url',
        'description',
        'contact_phone',
        'whatsapp_number',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'perches' => 'decimal:2',
        'beds' => 'integer',
        'baths' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Resolves the full URL to the flyer artwork image (properly URL-encoded for spaces/special chars).
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return MediaUrl::absolute('images/win win solutions.png');
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return MediaUrl::absolute($this->image_path);
        }

        // Check if path exists directly in public (e.g., images/for-sale/Kotiyakumbura house.jpg)
        $cleanPath = ltrim(str_replace('\\', '/', $this->image_path), '/');
        if (file_exists(public_path($cleanPath))) {
            return MediaUrl::absolute($cleanPath);
        }

        // Check in images/for-sale with basename
        $basename = basename($cleanPath);
        if (file_exists(public_path('images/for-sale/' . $basename))) {
            return MediaUrl::absolute('images/for-sale/' . $basename);
        }

        // Check in public storage
        if (file_exists(public_path('storage/' . $cleanPath))) {
            return MediaUrl::absolute('storage/' . $cleanPath);
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            return MediaUrl::absolute(Storage::disk('public')->url($cleanPath));
        }

        return MediaUrl::absolute($cleanPath);
    }

    /**
     * Pre-formatted WhatsApp Direct Chat Link with inquiry details.
     */
    public function getWhatsappUrlAttribute(): string
    {
        $num = preg_replace('/[^0-9]/', '', $this->whatsapp_number ?: '94742586690');
        $msg = "Hello Win Win Solutions, I am interested in your property advertisement:\n" .
               "• Property: " . $this->title . "\n" .
               ($this->location ? "• Location: " . $this->location . "\n" : "") .
               ($this->price_text ? "• Price: " . $this->price_text . "\n" : "") .
               "Please share more details, deeds, and arrange an inspection.";

        return 'https://wa.me/' . $num . '?text=' . urlencode($msg);
    }

    /**
     * Quick physical spec tags summary (e.g. 15 Perches • 3 Beds • 2 Baths).
     */
    public function getSpecsSummaryAttribute(): string
    {
        $specs = [];

        if ($this->perches) {
            $specs[] = rtrim(rtrim((string)$this->perches, '0'), '.') . ' Perches';
        }

        if ($this->beds) {
            $specs[] = $this->beds . ' Beds';
        }

        if ($this->baths) {
            $specs[] = $this->baths . ' Baths';
        }

        return implode(' • ', $specs);
    }
}
