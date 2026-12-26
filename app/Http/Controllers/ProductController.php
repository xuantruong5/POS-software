<?php

namespace App\Http\Controllers;
use App\Http\Requests\Product\Products\StoreCategoryRequest;
use App\Http\Requests\Product\Products\StoreRequest;
use App\Models\Product\Category;
use App\Models\Product\Product;
use App\Models\Product\PriceList;
use App\Models\Product\ProductBranch;
use App\Models\Product\ProductCombo;
use App\Models\Product\ProductComboItem;
use App\Models\Product\ProductUnit;
use App\Models\Product\ProductVariant;
use App\Models\Product\ProductPrice;




use App\Models\Inventory\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Product\Brand\StoreBrandRequest;
use App\Http\Requests\Product\PriceList\storePriceListRequest;
use App\Http\Requests\Product\Products\StoreComBoRequest;
use App\Models\Product\Brand;

class ProductController extends Controller
{
    public function getCategory() 
    {
        $categories = Category::where('trang_thai', 1)
            ->orderBy('id')
            ->get();
        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách nhóm hàng thành công',
            'data' => $categories,
        ]);
    }
    public function storeCategory(StoreCategoryRequest $request)
    {
        $category = Category::create([
            'ten_danh_muc' => $request->ten_danh_muc,
            'id_parent' => $request->id_parent,
            'mo_ta' => $request->mo_ta,
            'trang_thai' => 1,
        ]);
        return response()->json([
            'message' => 'Tạo nhóm hàng thành công',
            'data' => $category,
        ], 201);
    }


   


    public function getProduct(Request $request)
    {
        $user = $request->system_user;
        $storeId = $user->id_store;
        $branchId = $user->id_branch;

        // 1. Lấy danh sách sản phẩm
        $products = DB::table('products')
            ->join('product_branches', 'products.id', '=', 'product_branches.id_product')
            ->join('categories', 'products.id_category', '=', 'categories.id')
            ->leftJoin('brands', 'products.id_brand', '=', 'brands.id')
            ->where('products.id_store', $storeId)
            ->where('product_branches.id_branch', $branchId)
            ->select( 'products.*', 'categories.ten_danh_muc', 'brands.ten_thuong_hieu')
            ->get();
        // 2. Lấy tồn kho theo sản phẩm và chi nhánh
        $inventory = DB::table('inventories')
            ->leftJoin('vi_tri_de_hang', 'inventories.id_location', '=', 'vi_tri_de_hang.id')
            ->where('inventories.id_branch', $branchId)
            ->select( 'inventories.id_product', 'inventories.id_location', 'vi_tri_de_hang.ten_vi_tri',
                DB::raw('SUM(inventories.so_luong_ton) as so_luong_ton'),
                DB::raw('SUM(inventories.ton_kho_toi_thieu) as ton_kho_toi_thieu'),
                DB::raw('SUM(inventories.ton_kho_toi_da) as ton_kho_toi_da')
            )
            ->groupBy(
                'inventories.id_product',
                'inventories.id_location',
                'vi_tri_de_hang.ten_vi_tri'
            )
            ->get();

        // 3. Lấy danh sách kênh bán
        $salesChannels = DB::table('product_sales_channels')
            ->join('sales_channels', 'product_sales_channels.id_sales_channel', '=', 'sales_channels.id')
            ->join('products', 'product_sales_channels.id_product', '=', 'products.id')
            ->where('products.id_store', $storeId)
            ->select('product_sales_channels.id_product', 'sales_channels.id as id_sales_channel', 'sales_channels.channel_name' )
            ->get();

        // 4. Lấy danh sách biến thể
        $variants = DB::table('product_variants')
            ->join('products', 'product_variants.id_product', '=', 'products.id')
            ->where('products.id_store', $storeId)
            ->select( 'product_variants.*' )
            ->get();

        // 5. Lấy danh sách bảng giá
        $prices = DB::table('product_prices')
            ->join('products', 'product_prices.id_product', '=', 'products.id')
            ->leftJoin('price_lists', 'product_prices.id_price_list', '=', 'price_lists.id')
            ->where('products.id_store', $storeId)
            ->select( 'product_prices.*', 'price_lists.ten_bang_gia' )
            ->get();

        // 6. Lấy danh sách đơn vị tính
        $units = DB::table('product_units')
            ->join('products', 'product_units.id_product', '=', 'products.id')
            ->where('products.id_store', $storeId)
            ->select( 'product_units.*' )
            ->get();
      
        

        // 7. Trả kết quả JSON
        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách sản phẩm thành công',
            'id_store' => $storeId,
            'id_branch' => $branchId,
            'data' => $products,
            'inventory' => $inventory,
            'sales_channels' => $salesChannels,
            'variants' => $variants,
            'prices' => $prices,
            'units' => $units,
        ]);
    }





    public function store(StoreRequest $request)
    {
        $user = $request->system_user;

        // Lấy mã sản phẩm lớn nhất
        $lastProduct = Product::orderBy('id', 'desc')->first();

        $nextNumber = $lastProduct
            ? (int) substr($lastProduct->ma_san_pham, 2) + 1
            : 1;

        $maSanPham = 'SP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Tạo sản phẩm
        $product = Product::create([
            'id_category' => $request->id_category,
            'id_store' => $user->id_store,
            'loai_hang' => $request->loai_hang,
            'ten_san_pham' => $request->ten_san_pham,
            'ma_san_pham' => $maSanPham,
            'ma_vach' => $request->ma_vach,
            'hinh_anh' => $request->hinh_anh,
            'id_brand' => $request->id_brand,
            'trong_luong' => $request->trong_luong,
            'gia_von' => $request->gia_von ?? 0,
            'gia_ban' => $request->gia_ban ?? 0,
            'ban_chay' => false,
            'khach_dat' => false,
            'trang_thai' => true,
        ]);

        // Gắn sản phẩm với chi nhánh
        ProductBranch::create([
            'id_product' => $product->id,
            'id_branch' => $user->id_branch,
            'trang_thai' => true,
        ]);

        // Tạo tồn kho
        Inventory::create([
            'id_product' => $product->id,
            'id_branch' => $user->id_branch,
            'so_luong_ton' => $request->so_luong_ton ?? 0,
            'ton_kho_toi_thieu' => $request->ton_kho_toi_thieu ?? 0,
            'ton_kho_toi_da' => $request->ton_kho_toi_da ?? 0,
            'id_location' => $request->vi_tri_de_hang ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thêm sản phẩm thành công.',
            'data' => $product,
        ], 201);
    }

    public function storeBrand(StoreBrandRequest $request)
    {
        $brand = Brand::where('ten_thuong_hieu', $request->ten_thuong_hieu)->first();
        if ($brand) {
            return response()->json([
                'status' => false,
                'message' => 'Thương hiệu ' . $request->ten_thuong_hieu . ' đã tồn tại',
            ], 400);
        }

        Brand::create([ 'ten_thuong_hieu' => $request->ten_thuong_hieu, ]);

        return response()->json([
            'status' => true,
            'message' => 'Thêm mới thương hiệu ' . $request->ten_thuong_hieu . ' thành công',
        ]);
    }
    public function getBrand()
    {
        $brands = Brand::select('id', 'ten_thuong_hieu')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Lấy danh sách thương hiệu thành công.',
            'data' => $brands,
        ]);
    }



    public function storePriceList(storePriceListRequest $request)
    {
        $check = PriceList::where('ten_bang_gia',$request->ten_bang_gia)->exists();

        if ($check) {
            return response()->json([
                'success' => false,
                'message' => 'Tên bảng giá đã tồn tại.'
            ], 422);
        }
    
        $priceList = PriceList::create([
            'ten_bang_gia' => $request->ten_bang_gia,
            // Giao diện hiện tại không có trường này
            'loai_bang_gia' => $request->loai_bang_gia,
            'mo_ta' => $request->mo_ta,
            'tu_ngay' => $request->tu_ngay,
            'den_ngay' => $request->den_ngay,
            'trang_thai' => $request->trang_thai,
            'cho_ban_ngoai_bang_gia' =>$request->cho_ban_ngoai_bang_gia,
            'canh_bao_ngoai_bang_gia' =>$request->canh_bao_ngoai_bang_gia,
            // Công thức
            'loai_cong_thuc' =>$request->loai_cong_thuc,
            'id_bang_gia_goc' => $request->id_bang_gia_goc,
            'phep_tinh' =>$request->phep_tinh,
            'gia_tri_cong_thuc' =>$request->gia_tri_cong_thuc,
            'don_vi_cong_thuc' =>$request->don_vi_cong_thuc,
        ]);
       

        return response()->json([
            'success' => true,
            'message' => 'Tạo bảng giá thành công.',
            'data' => $priceList
        ], 201);
    }


    public function storeCombo(StoreComBoRequest $request)
    {
        $check = Product::where('id_store', $request->id_store)
            ->where('ma_san_pham', $request->ma_san_pham)
            ->first();

        if ($check) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm Combo đã tồn tại.',
                'id_product' => $check->id,
            ], 409);
        }

        // 1. Tạo sản phẩm Combo
        $product = Product::create([
            'id_category' => $request->id_category,
            'id_store' => $request->id_store,
            'id_brand' => $request->id_brand,
            'loai_hang' => Product::COMBO_DONGGOI,
            'ten_san_pham' => $request->ten_san_pham,
            'ma_san_pham' => $request->ma_san_pham,
            'ma_vach' => $request->ma_vach,
            'hinh_anh' => $request->hinh_anh,
            'trong_luong' => $request->trong_luong,
            'gia_nhap_cuoi' => 0,
            'gia_von' => 0,
            'gia_ban' => $request->gia_ban,
            'ban_chay' => false,
            'khach_dat' => false,
            'trang_thai' => 1,
        ]);

        // 2. Gán sản phẩm Combo vào chi nhánh
        ProductBranch::create([
            'id_product' => $product->id,
            'id_branch' => $request->id_branch,
            'trang_thai' => true,
        ]);

        // 3. Tạo thông tin Combo
        $productCombo = ProductCombo::create([
            'id_product' => $product->id,
            'mo_ta' => $request->mo_ta,
            'ghi_chu' => $request->ghi_chu,
        ]);

        // 4. Thêm sản phẩm vào Combo
        foreach ($request->items as $item) {
            ProductComboItem::create([
                'id_product_combo' => $productCombo->id,
                'id_product' => $item['id_product'],
                'so_luong' => $item['so_luong'],
            ]);
        }

        // 5. Thêm đơn vị tính
        if ($request->has('units')) {
            foreach ($request->units as $unit) {
                ProductUnit::create([
                    'id_product' => $product->id,
                    'ten_don_vi' => $unit['ten_don_vi'],
                    'gia_ban_don_vi' => $unit['gia_ban_don_vi'],
                ]);
            }
        }

        // 6. Thêm thuộc tính
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                ProductVariant::create([
                    'id_product' => $product->id,
                    'ma_bien_the' => 'BT' . strtoupper(uniqid()),
                    'ten_bien_the' => $variant['ten_bien_the'],
                    'gia_tri' => $variant['gia_tri'],
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Tạo Combo thành công.',
            'id_product' => $product->id,
            'id_product_combo' => $productCombo->id,
        ], 201);
    }

    public function allProduct($id)
    {
        $priceList = PriceList::find($id);
        if (!$priceList) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bảng giá.'
            ], 404);
        }

        $products = Product::where('trang_thai', 1)->get();

        foreach ($products as $product) {
            if ($priceList->loai_cong_thuc === 'gia_von') {
                $giaGoc = $product->gia_von;

            } elseif ($priceList->loai_cong_thuc === 'gia_nhap_cuoi') {
                $giaGoc = $product->gia_nhap_cuoi;

            } elseif ($priceList->loai_cong_thuc === 'gia_ban') {
                $giaGoc = $product->gia_ban;
            }
            if ($priceList->don_vi_cong_thuc === 'percent') {
                $giaThayDoi = $giaGoc * $priceList->gia_tri_cong_thuc / 100;
            } else {
                $giaThayDoi = $priceList->gia_tri_cong_thuc;
            }
            if ($priceList->phep_tinh === 'cong') {
                $donGia = $giaGoc + $giaThayDoi;
            } else {
                $donGia = max(0, $giaGoc - $giaThayDoi);
            }
            ProductPrice::updateOrCreate(
                [
                    'id_price_list' => $priceList->id,
                    'id_product' => $product->id,
                ],
                [
                    'don_gia' => $donGia,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã áp dụng bảng giá cho tất cả hàng hóa.'
        ]);
    }






    

    



}
