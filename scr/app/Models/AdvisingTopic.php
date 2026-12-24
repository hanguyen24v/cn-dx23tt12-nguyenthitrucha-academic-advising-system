<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'description', 'is_active'])]
class AdvisingTopic extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function advisors(): BelongsToMany
    {
        return $this->belongsToMany(AdvisorProfile::class, 'advisor_topic');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
