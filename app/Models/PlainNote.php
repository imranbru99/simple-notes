<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlainNote extends Model
{
    protected $table = 'plain_notes';

    protected $fillable = ['title', 'body', 'pinned', 'written_on'];

    protected $casts = ['pinned' => 'boolean', 'written_on' => 'date'];
}
