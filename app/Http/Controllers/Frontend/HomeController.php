<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\category;
use App\Models\Product;
use App\Models\slider;
use Carbon\Carbon;

class HomeController extends Controller
{
    // Home/index pages

    public function index()
    {
        $sliders = Slider::where('is_active', 1)
            ->orderBy('position', 'ASC')
            ->get();

        $dealsOfTheDay = Product::orderBy('selling_price', 'DESC')->limit(2)->get();
        $newArrivals = Product::latest()->limit(4)->get();
        $featured = Product::where('is_featured', 1)->limit(4)->get();
        $is_special = Product::where('is_special', 1)->limit(3)->get();
        $flash = Product::where('is_flash', 1)->limit(3)->get();

        $brands = Brand::latest()
            ->where('status', 'active')
            ->limit(5)
            ->get();

        $categories = Category::orderBy('created_at', 'desc')
            ->where('status', 1)
            ->get();

        $weekly = Product::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ])->latest()->limit(3)->get();

        $activeBanners = Banner::where('is_active', 1)->limit(1)->get();

        $products = Product::with('category', 'brand')->get();

        return view('Frontend.index', compact(
            'sliders',
            'products',
            'dealsOfTheDay',
            'newArrivals',
            'activeBanners',
            'featured',
            'is_special',
            'flash',
            'weekly',
            'brands',
            'categories'
        ));
    }

    public function index2()
    {
        return view('Frontend.index_2');
    }

    public function index3()
    {
        return view('Frontend.index_3');
    }

    // Info/about/contact pages
    public function about()
    {
        return view('Frontend.about');
    }

    public function contact()
    {
        return view('Frontend.contact');
    }

    public function faq()
    {
        return view('Frontend.faq');
    }

    // Blog pages matching blade file names
    public function blogDetail()
    {
        return view('Frontend.blog_detail');
    }

    public function blogLeftSidebar()
    {
        return view('Frontend.blog_left_sidebar');
    }

    public function blogMasonry()
    {
        return view('Frontend.blog_masonry');
    }

    public function blogRightSidebar()
    {
        return view('Frontend.blog_right_sidebar');
    }

    public function blogSidebarNone()
    {
        return view('Frontend.blog_sidebar_none');
    }

    public function cart()
    {
        return view('Frontend.cart');
    }

    public function checkout()
    {
        return view('Frontend.checkout');
    }

    public function dashboard()
    {
        return view('Frontend.dashboard');
    }

    public function wishlist()
    {
        return view('Frontend.wishlist');
    }

    public function dash_address_add()
    {
        return view('Frontend.dash_address_add');
    }

    public function dash_address_book()
    {
        return view('Frontend.dash_address_book');
    }

    public function dash_address_edit()
    {
        return view('Frontend.dash_address_edit');
    }

    public function dash_address_make_default()
    {
        return view('Frontend.dash_address_make_default');
    }

    public function dash_cancellation()
    {
        return view('Frontend.dash_cancellation');
    }

    public function dash_edit_profile()
    {
        return view('Frontend.dash_edit_profile');
    }

    public function dash_manage_order()
    {
        return view('Frontend.dash_manage_order');
    }

    public function dash_my_order()
    {
        return view('Frontend.dash_my_order');
    }

    public function dash_payment_option()
    {
        return view('Frontend.dash_payment_option');
    }

    public function dash_track_order()
    {
        return view('Frontend.dash_track_order');
    }

    public function empty_cart()
    {
        return view('Frontend.empty_cart');
    }

    public function empty_search()
    {
        return view('Frontend.empty_search');
    }

    public function empty_wishlist()
    {
        return view('Frontend.empty_wishlist');
    }

    public function shop_grid_full()
    {
        return view('Frontend.shop_grid_full');
    }

    public function shop_grid_left()
    {
        return view('Frontend.shop_grid_left');
    }

    public function shop_grid_right()
    {
        return view('Frontend.shop_grid_right');
    }

    public function shop_list_full()
    {
        return view('Frontend.shop_list_full');
    }

    public function shop_list_right()
    {
        return view('Frontend.shop_list_right');
    }

    public function shop_list_left()
    {
        return view('Frontend.shop_list_left');
    }

    public function shop_side_version_2()
    {
        return view('Frontend.shop_side_version_2');
    }

    public function product_detail_affiliate()
    {
        return view('Frontend.shop_side_version_2');
    }

    public function product_detail_variable()
    {
        return view('Frontend.shop_side_version_2');
    }

    public function product_detail()
    {
        return view('Frontend.shop_side_version_2');
    }
}
