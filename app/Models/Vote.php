<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $table = 'votes';
    protected $fillable = ['user_id','kandidat_id'];

    public function kandidat()
    {
        return $this->belongsTo(Kandidat::class, 'kandidat_id');
    }

    public function user()
    {
        // pastikan pakai App\Models\User
        return $this->belongsTo(User::class, 'user_id');
    }
    

}

   

    // protected $table = 'votes'; // pastikan pakai tabel 'votes'
    // protected $fillable = ['user_id', 'kandidat_id'];

    // public function kandidat()
    // {
    //     return $this->belongsTo(Kandidat::class, 'kandidat_id');
    // }

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }



