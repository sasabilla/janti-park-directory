<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'zone_id',
        'name',
        'slug',
        'icon',
        'description',
        'coord_x',
        'coord_y',
        'open_hours',
        'is_accessible',
        'is_active',
        'tags',
    ];

    protected $casts = [
        'coord_x' => 'float',
        'coord_y' => 'float',
        'is_accessible' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function availableIcons(): array
    {
        return [
            'foam-pool' => 'Kolam Busa (Mandi Salju)',
            'kids-pool' => 'Kolam Anak',
            'swimmer' => 'Kolam Renang',
            'therapy' => 'Kolam Terapi',
            'fish' => 'Kolam Ikan',
            'lifebuoy' => 'Sewa Ban / Pelampung',
            'droplets' => 'Ketchehan / Bermain Air',
            'outbound' => 'Area Outbond',
            'flag' => 'Basecamp / Pos Outbound',
            'field' => 'Lapangan Terbuka',
            'tree' => 'Taman & Pohon',
            'leaf' => 'Taman Tanaman / Seledri',
            'tent' => 'Camping Ground',
            'utensils' => 'Warung / Kuliner',
            'bowl' => 'Lesehan / Makanan',
            'gazebo' => 'Gazebo / Saung',
            'joglo' => 'Pendopo / Joglo',
            'cup' => 'Pantry / Minuman',
            'mosque' => 'Musholla / Masjid',
            'toilet' => 'Toilet / Kamar Mandi',
            'smoking' => 'Smoking Area',
            'parking' => 'Zona Parkir',
            'car' => 'Loket Parkir / Kendaraan',
            'ticket' => 'Loket Masuk / Tiket',
            'building' => 'Kantor Pengelola',
            'hall' => 'Gedung Serbaguna',
            'first-aid' => 'Pangkalan Rescue / P3K',
            'shield' => 'Basecamp Operasional',
            'warehouse' => 'Gudang / Logistik',
            'map-pin' => 'Pin Lokasi Umum',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}
