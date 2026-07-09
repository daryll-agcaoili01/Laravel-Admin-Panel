<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateVotesTable extends Model
{
    //
    public function user(){
        return $this->belongsTo(User::class);
    }
        public function candidate(){
        return $this->belongsTo(Candidate::class);
    }
        public function poll(){
        return $this->belongsTo(Poll::class);
    }
}
