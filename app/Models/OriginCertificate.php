<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class OriginCertificate extends Model {
    protected $fillable=['origin_id','serial','product_id','variant_id','category_id','karat','weight','status','notes','image_path','manufacturer_name','hallmark','certificate_number','manufacturing_date'];
    protected function casts(): array {
        return ['manufacturing_date'=>'date'];
    }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function ownerships(): HasMany { return $this->hasMany(Ownership::class,'origin_certificate_id'); }
    public function transfers(): HasMany { return $this->hasMany(OwnershipTransfer::class,'origin_certificate_id'); }
    public function incidentReports(): HasMany { return $this->hasMany(IncidentReport::class,'origin_certificate_id'); }
    public function currentOwner() { return $this->ownerships()->latest()->first(); }
    public static function generateOriginId(string $cityCode, int $workshop, int $category): string {
        return "DRK-{$cityCode}-".str_pad((string)$workshop,3,'0',STR_PAD_LEFT)."-".str_pad((string)$category,3,'0',STR_PAD_LEFT)."-".str_pad(self::nextSerial(),6,'0',STR_PAD_LEFT);
    }
    public static function nextSerial(): int {
        return DB::transaction(function () {
            $row = DB::table('origin_certificates')
                ->lockForUpdate()
                ->orderByDesc('serial')
                ->value('serial');
            $last = $row ? (int)explode('-',$row)[4] ?? 0 : 0;
            return $last + 1;
        });
    }
    public static function createWithSerial(array $data): self {
        return DB::transaction(function () use ($data) {
            $cert = self::create($data);
            return $cert;
        });
    }
}
