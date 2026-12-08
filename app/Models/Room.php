<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPES = [
        'Standard Room' => [
            'tier' => 'Ekonomis',
            'description' => 'Kamar sederhana dengan fasilitas dasar untuk penyewa yang mengutamakan harga terjangkau.',
            'facilities' => [
                'Tempat tidur',
                'Lemari pakaian',
                'Meja kecil',
                'Kamar mandi bersama',
            ],
        ],
        'Superior Room' => [
            'tier' => 'Menengah',
            'description' => 'Kamar dengan fasilitas lebih lengkap dan kenyamanan lebih baik.',
            'facilities' => [
                'Tempat tidur',
                'Lemari pakaian',
                'Meja belajar',
                'AC',
                'Kamar mandi dalam',
            ],
        ],
        'Deluxe Room' => [
            'tier' => 'Premium',
            'description' => 'Kamar dengan fasilitas premium dan desain interior yang lebih nyaman.',
            'facilities' => [
                'Tempat tidur berkualitas',
                'Lemari pakaian',
                'Meja kerja',
                'AC',
                'Kamar mandi dalam',
                'Wi-Fi',
            ],
        ],
        'Executive Room' => [
            'tier' => 'Eksklusif',
            'description' => 'Kamar dengan ruang lebih luas dan fasilitas paling lengkap.',
            'facilities' => [
                'Tempat tidur besar',
                'Lemari pakaian',
                'Meja kerja',
                'AC',
                'Kamar mandi dalam',
                'Wi-Fi',
                'Sofa atau area santai',
            ],
        ],
    ];

    protected $fillable = [
        'room_number',
        'type',
        'price',
        'description',
        'facilities',
        'photo',
        'status',
    ];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function getTypeInfoAttribute(): ?array
    {
        return self::TYPES[$this->type] ?? null;
    }

    public function getFacilitiesListAttribute(): array
    {
        if (! empty($this->facilities)) {
            return array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', $this->facilities))));
        }

        return self::TYPES[$this->type]['facilities'] ?? [];
    }

    public function occupancies(): HasMany
    {
        return $this->hasMany(Occupancy::class);
    }

    public function currentOccupancy(): HasOne
    {
        return $this->hasOne(Occupancy::class)->where('status', 'active');
    }
}