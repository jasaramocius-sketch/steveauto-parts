<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use App\Models\ProductsImport;
use App\Models\ProductsExport;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use Auth;
use Cache;
use Illuminate\Support\Facades\DB;

class ProductBulkUploadController extends Controller
{
    public function __construct() {

        $this->middleware(['permission:product_bulk_import'])->only('index');
        $this->middleware(['permission:product_bulk_export'])->only('export');
    }

    public function index()
    {
        if (Auth::user()->user_type == 'seller') {
            if(Auth::user()->shop->verification_status){
                return view('seller.product_bulk_upload.index');
            }
            else{
                flash(translate('Your shop is not verified yet!'))->warning();
                return back();
            }
        }
        elseif (Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'staff') {
            return view('backend.product.bulk_upload.index');
        }
    }

    public function export(){
        // The catalog has ~760k products: loading them all as models and
        // building an XLSX never finished. Stream a CSV in chunks instead,
        // reading only the columns the catalog actually has.
        $filename = 'products-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows names correctly
            fputcsv($out, ['id', 'part_number', 'name', 'brand_id', 'brand', 'category_id', 'unit_price', 'commission', 'vendor_stock', 'super_stock', 'gtin_upc', 'main_image', 'featured', 'todays_deal']);

            DB::table('products')
                ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
                ->where('products.status', 1)
                ->select('products.id', 'products.part_number', 'products.name', 'products.brand_id', 'brands.name as brand',
                    'products.category_id', 'products.unit_price', 'products.commission', 'products.vendor_stock',
                    'products.super_stock', 'products.gtin_upc', 'products.main_image', 'products.featured', 'products.todays_deal')
                ->orderBy('products.id')
                ->chunkById(5000, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, (array) $row);
                    }
                    flush();
                }, 'products.id', 'id');

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf_download_category()
    {
        // ~21k categories is far too large for one PDF (mPDF failed with a
        // backtrack-limit error), so the category ID list is a CSV instead.
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['id', 'name', 'parent_id', 'parent_name', 'level']);

            DB::table('categories as c')
                ->leftJoin('categories as p', 'p.id', '=', 'c.parent_id')
                ->select('c.id', 'c.name', 'c.parent_id', 'p.name as parent_name', 'c.level')
                ->orderBy('c.id')
                ->chunkById(5000, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, (array) $row);
                    }
                }, 'c.id', 'id');

            fclose($out);
        }, 'categories.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf_download_brand()
    {
        $brands = Brand::all();

        return PDF::loadView('backend.downloads.brand',[
            'brands' => $brands,
        ], [], [])->download('brands.pdf');
    }

    public function pdf_download_seller()
    {
        $users = User::where('user_type','seller')->get();

        return PDF::loadView('backend.downloads.user',[
            'users' => $users,
        ], [], [])->download('user.pdf');

    }

    public function bulk_upload(Request $request)
    {
        if($request->hasFile('bulk_file')){
            $import = new ProductsImport;
            try {
                Excel::import($import, request()->file('bulk_file'));
            } catch (\Throwable $e) {
                report($e);
                flash(translate('The file could not be read. Please use the CSV template.'))->error();
                return back();
            }

            $summary = translate('Import finished').': '.$import->created.' '.translate('created').', '.$import->updated.' '.translate('updated').', '.count($import->skipped).' '.translate('skipped').'.';
            if ($import->skipped) {
                flash($summary.' '.implode(' | ', array_slice($import->skipped, 0, 10)).(count($import->skipped) > 10 ? ' …' : ''))->warning();
            } else {
                flash($summary)->success();
            }

            Cache::forget('category_product_counts_v8');
        }

        return back();
    }

}
