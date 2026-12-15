<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int                             $id
 * @property string                          $name
 * @property bool                            $status
 * @property \Illuminate\Support\Carbon      $created_at
 * @property \Illuminate\Support\Carbon      $updated_at
 */

class Task extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */

    protected $fillable = [
        'name',
        'status',
        'due_date',
    ]; 
    
    /**
     * @var array<string, string>
     */

    protected $casts = [
        'status' => 'boolean',
        'due_date' => 'date',
    ];
}
