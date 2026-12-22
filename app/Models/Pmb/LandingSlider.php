<?php

namespace App\Models\Pmb;

use Illuminate\Database\Eloquent\Model;

class LandingSlider extends Model
{
    protected $table = 'pmb_landing_sliders';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return route('pmb.sliders.image', $this->id);
    }
}
