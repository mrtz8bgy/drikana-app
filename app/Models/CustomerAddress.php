<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CustomerAddress extends Model {
    protected $fillable=['user_id','title','recipient_name','phone','postal_code','address','city','province','is_default'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function setDefault(): void {
        if ($this->is_default) return;
        self::where('user_id',$this->user_id)->update(['is_default'=>false]);
        $this->update(['is_default'=>true]);
    }
}
