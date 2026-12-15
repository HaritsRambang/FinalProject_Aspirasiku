<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    const UPDATED_AT = null;

    protected $guarded = ['id'];
    protected $hidden = ['file_contents'];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }
}
