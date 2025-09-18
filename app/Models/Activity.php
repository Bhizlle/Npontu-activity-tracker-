<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'activity_date',
        'status',
        'remark',
    ];

    public function updatedBy() {
    return $this->belongsTo(User::class, 'updated_by');
}


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
