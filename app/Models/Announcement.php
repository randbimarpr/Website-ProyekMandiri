<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'content', 'category', 'author_id'])]
class Announcement extends Model
{
    // The author (user) of the announcement
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
