<?php

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = ['category_id', 'type', 'title', 'description', 'location', 'incident_date', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return ['status' => ComplaintStatus::class, 'incident_date' => 'date', 'resolved_at' => 'datetime', 'follow_up_due_on' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class)->select(['id','complaint_id','original_name','file_path','mime_type','file_size','created_at']);
    }

    public function responses()
    {
        return $this->hasMany(Response::class)->orderBy('created_at')->orderBy('id');
    }

    public function histories()
    {
        return $this->hasMany(StatusHistory::class)->orderBy('created_at')->orderBy('id');
    }
}
