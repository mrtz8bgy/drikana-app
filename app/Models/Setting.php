<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model {
    protected $fillable = ['key','value','group'];
    public const MARKET_PRICE_ITEMS = [
        'gold_18k'=>['label'=>'طلای ۱۸ عیار','icon'=>'Au','unit'=>'تومان / گرم','default'=>0],
        'dollar'=>['label'=>'دلار آمریکا','icon'=>'$','unit'=>'تومان','default'=>0],
        'coin'=>['label'=>'سکه تمام بهار آزادی','icon'=>'◉','unit'=>'تومان','default'=>0],
        'euro'=>['label'=>'یورو','icon'=>'€','unit'=>'تومان','default'=>0],
    ];

    public static function getValue(string $key, $default = null) {
        return static::where('key',$key)->value('value') ?? $default;
    }

    public static function setValue(string $key, $value, string $group='general'): void {
        static::updateOrCreate(['key'=>$key],['value'=>$value,'group'=>$group]);
    }

    public static function marketPrices(): array {
        $values = static::whereIn('key', array_keys(self::MARKET_PRICE_ITEMS))->pluck('value', 'key');
        $prices = [];

        foreach (self::MARKET_PRICE_ITEMS as $key => $item) {
            $prices[] = array_merge($item, [
                'key'=>$key,
                'value'=>(float) ($values[$key] ?? $item['default']),
            ]);
        }

        return $prices;
    }
}
