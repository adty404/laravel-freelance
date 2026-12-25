<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExperienceUser extends Model
{
    // use HasFactory;
    use SoftDeletes;

    public $table = 'experience_user';

    protected $casts = [
        'updated_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'detail_user_id', 
        'experience',
        'updated_at',
        'created_at',
        'deleted_at',
    ];

    // one to many
    public function detail_user()
    {
        return $this->belongsTo('App/Models/DetailUser', 'detail_user_id', 'id');
    }
}
