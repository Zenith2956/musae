<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'link',
    ];

    public $timestamps = false;

    protected $table = 'training_medias';
}
