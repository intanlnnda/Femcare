<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'experience_years' => 'integer',
            'consultation_fee' => 'integer',
            'reviews_count' => 'integer',
            'is_active' => 'boolean',
            'slot_duration_minutes' => 'integer',
            'unavailable_dates' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function consultationBookings()
    {
        return $this->hasMany(ConsultationBooking::class);
    }

    /**
     * Resolve the expert's profile photo URL, guaranteeing a valid local portrait fallback.
     */
    public function getPhotoUrlAttribute(?string $value): string
    {
        if (! empty($value)) {
            $trimmed = ltrim($value, '/');
            if (! str_starts_with($trimmed, 'http') && file_exists(public_path($trimmed))) {
                return asset($trimmed);
            }

            if (filter_var($value, FILTER_VALIDATE_URL) && ! str_contains($value, 'images.unsplash.com')) {
                return $value;
            }
        }

        return asset($this->defaultLocalPortrait());
    }

    /**
     * Choose a matching local portrait from public/images/experts/ based on name/role/ID.
     */
    private function defaultLocalPortrait(): string
    {
        $name = mb_strtolower((string) $this->name);

        if (str_contains($name, 'farhan') || str_contains($name, 'budi')) {
            return 'images/experts/dr-farhan.jpg';
        }
        if (str_contains($name, 'citra')) {
            return 'images/experts/dr-citra.jpg';
        }
        if (str_contains($name, 'ratna')) {
            return 'images/experts/bidan-ratna.jpg';
        }
        if (str_contains($name, 'siti')) {
            return 'images/experts/bidan-siti.jpg';
        }
        if (str_contains($name, 'anisa')) {
            return 'images/experts/dr-anisa.jpg';
        }

        $role = mb_strtolower((string) $this->role_type);
        if (str_contains($role, 'bidan')) {
            $midwifePool = ['images/experts/bidan-ratna.jpg', 'images/experts/bidan-siti.jpg'];

            return $midwifePool[((int) ($this->id ?? 0)) % count($midwifePool)];
        }

        $doctorPool = ['images/experts/dr-anisa.jpg', 'images/experts/dr-citra.jpg'];

        return $doctorPool[((int) ($this->id ?? 0)) % count($doctorPool)];
    }
}
