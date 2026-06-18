<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    // Menonaktifkan updated_at karena kita hanya butuh waktu kapan dibuat (created_at)
    public $timestamps = false; 

    protected $fillable = [
        'user_id', 
        'school_name', 
        'action', 
        'created_at'
    ];

    // Relasi untuk mengambil nama User/Operator yang melakukan aksi
    public function user() {
        return $this->belongsTo(User::class);
    }
}