<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DailyStat extends Model {
    protected $fillable=['date','orders_count','sales_amount','new_customers','page_views'];
    protected $casts=['date'=>'date','orders_count'=>'integer','sales_amount'=>'decimal:2','new_customers'=>'integer','page_views'=>'integer'];
    public $timestamps=false;
}
