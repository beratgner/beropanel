<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayoutConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'layout_data',
        'navbar_config',
        'is_active'
    ];

    protected $casts = [
        'layout_data' => 'array',
        'navbar_config' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Get the active layout configuration
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Set this configuration as active
     */
    public function setActive()
    {
        // Deactivate all other configurations
        self::where('is_active', true)->update(['is_active' => false]);
        
        // Activate this one
        $this->update(['is_active' => true]);
    }
}
