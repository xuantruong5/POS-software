<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use Database\Seeders\Core\StoreSeeder;
use Database\Seeders\Core\BranchSeeder;
use Database\Seeders\Core\SystemSeeder;
use Database\Seeders\Core\SystemUserSeeder;
use Database\Seeders\Authorization\ClientSeeder;

use Database\Seeders\Authorization\PermissionSeeder;
use Database\Seeders\Authorization\SystemRoleSeeder;
use Database\Seeders\Authorization\RolePermissionSeeder;


//  product
use Database\Seeders\Product\CategoriesSeeder;
use Database\Seeders\Product\ProductSeeder;
use Database\Seeders\Product\PriceListsSeeder;
use Database\Seeders\Product\ProductPricesSeeder;
use Database\Seeders\Product\ProductCombosSeeder;
use Database\Seeders\Product\ProductBranchSeeder;
use Database\Seeders\Product\SalesChannelSeeder;
use Database\Seeders\Product\ProductSalesChannelSeeder;

// inventory 
use Database\Seeders\Inventory\InventorySeeder;
use Database\Seeders\Inventory\InventoryTransactionSeeder;
use Database\Seeders\Inventory\SupplierGroupSeeder;
use Database\Seeders\Inventory\SupplierSeeder;



use Database\Seeders\Order\PromotionCodeSeeder;





class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            SystemSeeder::class,
            SystemRoleSeeder::class,
            StoreSeeder::class,
            BranchSeeder::class,
            SystemUserSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            ClientSeeder::class,

            // product 
            CategoriesSeeder::class,
            ProductSeeder::class,
            PriceListsSeeder::class,
            ProductPricesSeeder::class,
            ProductCombosSeeder::class,
            ProductBranchSeeder::class,
            SalesChannelSeeder::class,
            ProductSalesChannelSeeder::class,

            // inventory
            InventorySeeder::class,
            InventoryTransactionSeeder::class,
            SupplierGroupSeeder::class,
            SupplierSeeder::class,

            // order
            PromotionCodeSeeder::class,

        ]);
    }
}
