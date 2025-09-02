<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    public $table = 'orders';

    protected $fillable = [
        'name',
        "email",
        'phone',
        'country',
        "details",
        "reference_style",
        "ppt_slide",
        "no_of_pages",
        "poster",
        "spacing",
        'subject',
        'sources_to_be_cited',
        "type_of_paper",
        "academic",
        "deadline",
        "academic_level_id",
        "deadline_id",
        "paper_topic",
        "price_per_page",
        "price_per_slide",
        "price_per_poster",
        "total_price",
        "status_id",
        "user_id",
    ];
    
    
    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id' );
    }

    public function careerLevel()
    {
        return $this->belongsTo(AcademicLevels::class, 'academic_level_id','id' );
    }
    
    public function orderService()
    {
        return $this->belongsTo(OrderService::class,'order_service','id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function deadline()
    {
        return $this->belongsTo(Deadline::class,'deadline_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class,'status_id', 'id');
    }

}
