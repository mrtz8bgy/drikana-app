<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ProductReview extends Model {
    protected $fillable=['user_id','product_id','rating','comment','is_approved'];
    protected $casts=['is_approved'=>'boolean','rating'=>'integer'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public static function averageRating(int $productId): float {
        $avg = self::where('product_id',$productId)->where('is_approved',true)->avg('rating');
        return round((float)$avg,1);
    }
    public static function countApproved(int $productId): int {
        return self::where('product_id',$productId)->where('is_approved',true)->count();
    }
}
