<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Debug: Log all request parameters
        \Log::info('Shop request parameters:', $request->all());
        
        $size = $request->query('size', 12);
        $order = $request->query('order', -1);
        $f_brands = $request->query('brands', '');
        
        // Handle categories - can be array (from checkboxes) or string (from old filter)
        $f_categories = '';
        if ($request->has('categories')) {
            $categories_input = $request->input('categories');
            
            if (is_array($categories_input)) {
                // If it's an array (from checkboxes), join with commas
                $f_categories = implode(',', array_filter($categories_input));
                \Log::info('Categories received as array', ['categories' => $categories_input]);
            } else {
                // If it's a string (from old filter system), use as is
                $f_categories = $categories_input ?: '';
                \Log::info('Categories received as string', ['categories' => $f_categories]);
            }
        }
        
        // Debug: Log filter parameters
        \Log::info('Final filter parameters:', [
            'size' => $size,
            'order' => $order,
            'f_brands' => $f_brands,
            'f_categories' => $f_categories
        ]);
        
        // Set a wider default price range to include all products
        $min_price = $request->query('min', 0);
        $max_price = $request->query('max', 100000);

        $o_column = 'id';
        $o_order = 'DESC';
        switch ($order) {
            case 1:
                $o_column = 'created_at';
                $o_order = 'DESC';
                break;
            case 2:
                $o_column = 'created_at';
                $o_order = 'ASC';
                break;
            case 3:
                $o_column = 'sales_price';
                $o_order = 'ASC';
                break;
            case 4:
                $o_column = 'sales_price';
                $o_order = 'DESC';
                break;
        }

        $query = Product::query();

        // Apply category filter only if valid
        if ($f_categories && $f_categories !== '') {
            \Log::info('Processing category filter', ['categories' => $f_categories]);
            
            // Now we can safely explode since we know it's a string
            $category_ids = array_filter(explode(',', $f_categories), function($id) {
                return is_numeric(trim($id)) && trim($id) > 0;
            });
            
            // Clean up the IDs (remove whitespace)
            $category_ids = array_map('trim', $category_ids);
            
            \Log::info('Parsed category IDs', ['ids' => $category_ids]);
            
            if (!empty($category_ids)) {
                $query->whereIn('category_id', $category_ids);
                \Log::info('Applied category filter to query');
                
                // Debug: Check if categories exist
                $existing_categories = Category::whereIn('id', $category_ids)->pluck('name', 'id');
                \Log::info('Found existing categories', ['categories' => $existing_categories->toArray()]);
            } else {
                \Log::warning('No valid category IDs found after filtering');
            }
        }

        // Apply brand filter only if valid
        if ($f_brands && $f_brands !== '') {
            \Log::info('Processing brand filter', ['brands' => $f_brands]);
            $brand_ids = array_filter(explode(',', $f_brands), 'is_numeric');
            if (!empty($brand_ids)) {
                $query->whereIn('brand_id', $brand_ids);
                \Log::info('Applied brand filter to query');
            }
        }

        // Apply price filter
        $query->where(function ($q) use ($min_price, $max_price) {
            $q->whereBetween('regular_price', [$min_price, $max_price])
              ->orWhere(function ($q2) use ($min_price, $max_price) {
                  $q2->whereNotNull('sales_price')
                     ->where('sales_price', '!=', '')
                     ->whereBetween('sales_price', [$min_price, $max_price]);
              });
        });

        // Debug: Log the final query before execution
        \Log::info('Final query SQL:', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings()
        ]);

        $products = $query->orderBy($o_column, $o_order)->paginate($size)->withQueryString();

        // Debug: Log product counts and query results
        \Log::info('Query results:', [
            'total_products' => $products->total(),
            'current_page_count' => $products->count(),
            'current_page' => $products->currentPage()
        ]);

        // Debug: Log first few product IDs and their categories
        if ($products->count() > 0) {
            $sample_products = $products->take(3)->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category->name ?? 'No Category'
                ];
            });
            \Log::info('Sample products', ['products' => $sample_products->toArray()]);
        }

        $brands = Brand::orderBy('name', 'ASC')->get();
        $categories = Category::orderBy('name', 'ASC')->get();
        
        // Debug: Log categories being passed to view
        \Log::info('Categories passed to view', ['categories' => $categories->pluck('name', 'id')->toArray()]);

        return view('shop', compact('products', 'size', 'order', 'brands', 'f_brands', 'categories', 'f_categories', 'min_price', 'max_price'));
    }

    public function product_details($product_slug)
    {
        $product = Product::where('slug', $product_slug)->first();
        $rproducts = Product::where('slug', '<>', $product_slug)->get()->take(8);
        return view('details', compact('product', 'rproducts'));
    }
}