<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $with = ['subjects'];

    protected $fillable = [
        'name',
        'subject_id',
        'phone',
        'email',
        'adress',
    ];

    public function subjects()
    {
        return $this->belongsTo(Subject::class,'subject_id');
    }
}
