<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category; use App\Models\Vendor; use App\Models\VendorStore;
use App\Models\Product; use App\Models\ProductVariant; use App\Models\Inventory;
class MarketplaceSeeder extends Seeder {
    public function run(): void {
        $gold = Category::firstOrCreate(['slug'=>'gold-jewelry'],['name'=>'طلا و جواهر','sort_order'=>1]);
        $rings = Category::firstOrCreate(['slug'=>'rings'],['name'=>'انگشتر','parent_id'=>$gold->id,'sort_order'=>2]);
        $vendor = Vendor::firstOrCreate(['national_id'=>'1234567890'],['name'=>'فروشنده طلای تهران','status'=>'active','commission_percent'=>5]);
        $store = VendorStore::firstOrCreate(['slug'=>'zarin-gold-store'],['vendor_id'=>$vendor->id,'name'=>'فروشگاه طلای زرین','status'=>'active']);
        $product = Product::firstOrCreate(['slug'=>'princess-ring-18k'],['category_id'=>$rings->id,'vendor_store_id'=>$store->id,'title'=>'انگشتر طلای پرنسس ۱۸ عیار','sku'=>'RING-PRN-18K','description'=>'انگشتر طلای ۱۸ عیار','karat'=>18,'weight'=>4.5,'labor_fee_percent'=>7,'profit_percent'=>7,'status'=>'published','is_special'=>true]);
        $variant = ProductVariant::firstOrCreate(['sku'=>'RING-PRN-18K-14'],['product_id'=>$product->id,'size'=>'۱۴','weight'=>4.5,'price_override'=>26900000,'is_active'=>true]);
        Inventory::firstOrCreate(['variant_id'=>$variant->id],['quantity'=>12,'reserved'=>0]);
        Product::firstOrCreate(['slug'=>'bracelet-karatba-18k'],['category_id'=>$gold->id,'vendor_store_id'=>$store->id,'title'=>'دستبند طلای کارتبه ۱۸ عیار','sku'=>'BRACE-KAR-18K','description'=>'دستبند طلای سنتی','karat'=>18,'weight'=>6.0,'labor_fee_percent'=>7,'profit_percent'=>7,'status'=>'published','is_special'=>false]);
    }
}
