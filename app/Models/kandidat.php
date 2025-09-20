<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kandidat extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'photo', 'jumlah_votes'];

    public function votes()
    {

        return $this->hasMany(Vote::class);
        
    }
    
}
