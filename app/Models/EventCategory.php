<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventCategory extends Model
{
    use SoftDeletes, HasFactory;
    protected $fillable =[
        'name',
        'slug',
        'status',
        'image',
    ];

    public function event(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function getRouteKeyName()
    {
        return 'slug'; // use slug as column name instead of id for the model brinding
    }
}
// create a event controller with   a resource 