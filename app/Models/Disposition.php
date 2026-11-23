<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    //
    use HasFactory;
    

    protected $guarded = ['id'];
    
    public function mail()
    {
        return this->belongsTo(Mail::class);
    }

    public function sender()
    {
        return this->belongsTo(User::Class, 'sender_id');
    }

    public function receiver()
    {
        return this->belongsTo(User::class, 'receiver_id');
    }
}
