<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['subject_id', 'type', 'score', 'date', 'comment'];

public function subject() {
    return $this->belongsTo(Subject::class);
}
}
