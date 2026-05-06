<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'sheet_id',
        'type',
        'content',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function sheet()
    {
        return $this->belongsTo(Sheet::class);
    }
}
