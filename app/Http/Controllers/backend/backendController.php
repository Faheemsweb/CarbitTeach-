<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\category;
use App\Models\ClientReview;
use App\Models\Deal;
use App\Models\Poster;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class backendController extends Controller
{
    public function index()
    {
        return view('backend.index');
    }

    // Category Function
    public function show_categories()
    {
        $categories = category::orderBy('created_at', 'desc')->get();

        return view('backend.pages.Categories.categories', compact('categories'));

    }

    public function show_add_categories()
    {
        return view('backend.pages.Categories.add_categories');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('backend.pages.Categories.edit_category', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$id,
            'status' => 'nullable|boolean',
        ]);

        $category->update([
            'name' => $validated['name'],
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('backend.show_categories');
    }

    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting category: '.$e->getMessage(),
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->status = $request->status;
        $category->save();

        return response()->json(['success' => true]);
    }

    public function store_categories(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        // Create the category with default status as active (true)
        category::create([
            'name' => $request->name,
            'status' => true,
        ]);

        return redirect()->route('backend.show_categories');
    }
    // End Catgeory

    // Brand Function
    // Display all brands
    public function show_brands()
    {
        $brands = Brand::latest()->paginate(10);

        return view('backend.pages.Brands.brand', compact('brands'));
    }

    // Show add brand form
    public function show_add_brands()
    {
        return view('backend.pages.Brands.add_brand');
    }

    // Store new brand
    public function store_brands(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands',

            'status' => 'required|in:active,inactive',
        ]);

        Brand::create($validated);

        return redirect()->route('backend.show_brands')
            ->with('success', 'Brand created successfully.');
    }

    // Edit brand
    public function edit_brand($id)
    {
        $brand = Brand::findOrFail($id);

        return view('backend.pages.Brands.edit_brand', compact('brand'));
    }

    // Update brand
    public function update_brand(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,'.$id,

            'status' => 'required|in:active,inactive',
        ]);

        $brand->update($validated);

        return redirect()->route('backend.show_brands')
            ->with('success', 'Brand updated successfully.');
    }

    // Delete brand
    public function destroy_brand($id)
    {

        try {
            $brand = Brand::findOrFail($id);
            $brand->delete();

            return response()->json([
                'success' => true,
                'message' => 'brand deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting brand: '.$e->getMessage(),
            ], 500);
        }

    }

    // End Brand Function

    // Product Functions

    public function show_products()
    {
        $products = Product::with(['brand', 'category'])
            ->latest()
            ->paginate(10);

        return view('backend.pages.Products.products', compact('products'));
    }

    // Show add product form
    public function show_add_products()
    {
        $brands = Brand::where('status', 'active')->get();
        $categories = category::where('status', '1')->get();

        return view('backend.pages.Products.add_product', compact('brands', 'categories'));
    }

    // Store new product
    public function store_products(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products',
            'sku' => 'nullable|string|max:100|unique:products',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'processor' => 'nullable|string|max:100',
            'processor_generation' => 'nullable|string|max:50',
            'ram_size' => 'nullable|string|max:50',
            'ram_type' => 'nullable|string|max:50',
            'storage_type' => 'nullable|string|max:50',
            'storage_capacity' => 'nullable|string|max:50',
            'graphics_card' => 'nullable|string|max:100',
            'screen_size' => 'nullable|string|max:50',
            'screen_resolution' => 'nullable|string|max:50',
            'operating_system' => 'nullable|string|max:100',
            'battery_life' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'base_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'is_featured' => 'boolean',
            'is_special' => 'boolean',
            'is_active' => 'boolean',
            'front_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'back_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image uploads
        if ($request->hasFile('front_image')) {
            $validated['front_image'] = $request->file('front_image')->store('products', 'public');
        }

        if ($request->hasFile('back_image')) {
            $validated['back_image'] = $request->file('back_image')->store('products', 'public');
        }

        // Handle gallery images
        $galleryImages = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('products/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryImages;
        }

        // Handle JSON fields
        if ($request->has('storage_upgrade_options')) {
            $validated['storage_upgrade_options'] = json_decode($request->storage_upgrade_options, true);
        }

        if ($request->has('ram_upgrade_options')) {
            $validated['ram_upgrade_options'] = json_decode($request->ram_upgrade_options, true);
        }

        if ($request->has('configurable_attributes')) {
            $validated['configurable_attributes'] = json_decode($request->configurable_attributes, true);
        }

        if ($request->has('base_configuration')) {
            $validated['base_configuration'] = json_decode($request->base_configuration, true);
        }

        Product::create($validated);

        return redirect()->route('backend.show_products')
            ->with('success', 'Product created successfully.');
    }

    // Edit product
    public function edit_product($id)
    {
        $product = Product::with(['brand', 'category'])->findOrFail($id);
        $brands = Brand::where('status', 'active')->get();
        $categories = Category::where('status', '1')->get();

        return view('backend.pages.Products.edit_product', compact('product', 'brands', 'categories'));
    }

    // Update product
    public function update_product(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,'.$id,
            'sku' => 'nullable|string|max:100|unique:products,sku,'.$id,
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'processor' => 'nullable|string|max:100',
            'processor_generation' => 'nullable|string|max:50',
            'ram_size' => 'nullable|string|max:50',
            'ram_type' => 'nullable|string|max:50',
            'storage_type' => 'nullable|string|max:50',
            'storage_capacity' => 'nullable|string|max:50',
            'graphics_card' => 'nullable|string|max:100',
            'screen_size' => 'nullable|string|max:50',
            'screen_resolution' => 'nullable|string|max:50',
            'operating_system' => 'nullable|string|max:100',
            'battery_life' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'base_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'is_featured' => 'boolean',
            'is_special' => 'boolean',
            'is_active' => 'boolean',
            'front_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'back_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image uploads - keep old images if not updated
        if ($request->hasFile('front_image')) {
            // Delete old image if exists
            if ($product->front_image) {
                Storage::disk('public')->delete($product->front_image);
            }
            $validated['front_image'] = $request->file('front_image')->store('products', 'public');
        } else {
            $validated['front_image'] = $product->front_image;
        }

        if ($request->hasFile('back_image')) {
            // Delete old image if exists
            if ($product->back_image) {
                Storage::disk('public')->delete($product->back_image);
            }
            $validated['back_image'] = $request->file('back_image')->store('products', 'public');
        } else {
            $validated['back_image'] = $product->back_image;
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            // Delete old gallery images if exists
            if ($product->gallery_images) {
                foreach ($product->gallery_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $galleryImages = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('products/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryImages;
        } else {
            $validated['gallery_images'] = $product->gallery_images;
        }

        // Handle JSON fields
        if ($request->has('storage_upgrade_options')) {
            $validated['storage_upgrade_options'] = json_decode($request->storage_upgrade_options, true);
        } else {
            $validated['storage_upgrade_options'] = $product->storage_upgrade_options;
        }

        if ($request->has('ram_upgrade_options')) {
            $validated['ram_upgrade_options'] = json_decode($request->ram_upgrade_options, true);
        } else {
            $validated['ram_upgrade_options'] = $product->ram_upgrade_options;
        }

        if ($request->has('configurable_attributes')) {
            $validated['configurable_attributes'] = json_decode($request->configurable_attributes, true);
        } else {
            $validated['configurable_attributes'] = $product->configurable_attributes;
        }

        if ($request->has('base_configuration')) {
            $validated['base_configuration'] = json_decode($request->base_configuration, true);
        } else {
            $validated['base_configuration'] = $product->base_configuration;
        }

        $product->update($validated);

        return redirect()->route('backend.show_products')
            ->with('success', 'Product updated successfully.');
    }

    // Delete product
    public function destroy_product($id)
    {
        try {
            $product = Product::findOrFail($id);

            // Delete images
            if ($product->front_image) {
                Storage::disk('public')->delete($product->front_image);
            }
            if ($product->back_image) {
                Storage::disk('public')->delete($product->back_image);
            }
            if ($product->gallery_images) {
                foreach ($product->gallery_images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting product: '.$e->getMessage(),
            ], 500);
        }
    }

    // Toggle product status
    public function update_product_status(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = $request->status == 'active';
        $product->save();

        return response()->json(['success' => true]);
    }

    // End Products Function
    // Banner Fucntion
    public function show_banners()
    {
        $banners = Banner::latest()->paginate(10);

        return view('backend.pages.Banner.banner', compact('banners'));
    }

    // Show add banner form
    public function show_add_banner()
    {
        return view('backend.pages.Banner.add_banner');
    }

    // Store new banner
    public function store_banner(Request $request)
    {
        $validated = $request->validate([
            'headline' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:120',
            'banner_image' => 'required|image|mimes:jpg,jpeg,png,gif,webp',
            'ends_at' => 'nullable|date|after:today',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('banner_image')) {
            $imagePath = $request->file('banner_image')->store('banners', 'public');
            $validated['banner_image'] = $imagePath;
        }

        Banner::create($validated);

        return redirect()->route('backend.show_banners')
            ->with('success', 'Banner created successfully.');
    }

    // Edit banner
    public function edit_banner($id)
    {
        $banner = Banner::findOrFail($id);

        return view('backend.pages.Banner.edit_banner', compact('banner'));
    }

    // Update banner
    public function update_banner(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'headline' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:120',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'ends_at' => 'nullable|date|after:today',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        // Handle image upload if new image provided
        if ($request->hasFile('banner_image')) {
            // Delete old image if exists
            if ($banner->banner_image && Storage::disk('public')->exists($banner->banner_image)) {
                Storage::disk('public')->delete($banner->banner_image);
            }

            $imagePath = $request->file('banner_image')->store('banners', 'public');
            $validated['banner_image'] = $imagePath;
        } else {
            // Keep existing image if not updating
            unset($validated['banner_image']);
        }

        $banner->update($validated);

        return redirect()->route('backend.show_banners')
            ->with('success', 'Banner updated successfully.');
    }

    // Delete banner
    public function destroy_banner($id)
    {
        try {
            $banner = Banner::findOrFail($id);

            // Delete image from storage
            if ($banner->banner_image && Storage::disk('public')->exists($banner->banner_image)) {
                Storage::disk('public')->delete($banner->banner_image);
            }

            $banner->delete();

            return response()->json([
                'success' => true,
                'message' => 'Banner deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting banner: '.$e->getMessage(),
            ], 500);
        }
    }
    // End Banner Fucntion

    // Display all deals
    public function show_deals()
    {
        $deals = Deal::with(['product.brand', 'product.category'])
            ->latest()
            ->paginate(10);

        return view('backend.pages.deals.deals', compact('deals'));
    }

    // Show add deal form
    public function show_add_deals()
    {
        $products = Product::with(['brand', 'category'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('backend.pages.Deals.add_deals', compact('products'));
    }

    // Store new deal
    public function store_deals(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'deal_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        Deal::create($validated);

        return redirect()->route('backend.show_deals')
            ->with('success', 'Deal created successfully.');
    }

    // Edit deal
    public function edit_deal($id)
    {
        $deal = Deal::with(['product.brand', 'product.category'])->findOrFail($id);
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('backend.pages.Deals.edit_deals', compact('deal', 'products'));
    }

    // Update deal
    public function update_deal(Request $request, $id)
    {
        $deal = Deal::findOrFail($id);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'deal_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $deal->update($validated);

        return redirect()->route('backend.show_deals')
            ->with('success', 'Deal updated successfully.');
    }

    // Delete deal
    public function destroy_deal($id)
    {
        try {
            $deal = Deal::findOrFail($id);
            $deal->delete();

            return response()->json([
                'success' => true,
                'message' => 'Deal deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting deal: '.$e->getMessage(),
            ], 500);
        }
    }

    // Toggle deal status
    public function update_deal_status(Request $request, $id)
    {
        $deal = Deal::findOrFail($id);
        $deal->is_active = $request->status == 'active';
        $deal->save();

        return response()->json(['success' => true]);
    }
    // Deals Function

    // Poster Functions
    // Display all posters
    public function show_posters()
    {
        $posters = Poster::latest()->paginate(10);

        return view('backend.pages.Posters.poster', compact('posters'));
    }

    // Show add poster form
    public function show_add_posters()
    {
        return view('backend.pages.Posters.add_poster');
    }

    // Store new poster
    public function store_posters(Request $request)
    {
        $validated = $request->validate(Poster::rules());

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posters', 'public');
        }

        Poster::create($validated);

        return redirect()->route('backend.show_posters')
            ->with('success', 'Poster created successfully.');
    }

    // Edit poster
    public function edit_poster($id)
    {
        $poster = Poster::findOrFail($id);

        return view('backend.pages.Posters.edit_poster', compact('poster'));
    }

    // Update poster
    public function update_poster(Request $request, $id)
    {
        $poster = Poster::findOrFail($id);

        $validated = $request->validate(Poster::rules($id));

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($poster->image) {
                Storage::disk('public')->delete($poster->image);
            }
            $validated['image'] = $request->file('image')->store('posters', 'public');
        } elseif ($request->has('remove_image') && $poster->image) {
            Storage::disk('public')->delete($poster->image);
            $validated['image'] = null;
        } else {
            $validated['image'] = $poster->image;
        }

        $poster->update($validated);

        return redirect()->route('backend.show_posters')
            ->with('success', 'Poster updated successfully.');
    }

    // Delete poster
    public function destroy_poster($id)
    {
        try {
            $poster = Poster::findOrFail($id);

            // Delete image if exists
            if ($poster->image) {
                Storage::disk('public')->delete($poster->image);
            }

            $poster->delete();

            return response()->json([
                'success' => true,
                'message' => 'Poster deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting poster: '.$e->getMessage(),
            ], 500);
        }
    }

    // View poster details
    public function view_poster($id)
    {
        $poster = Poster::findOrFail($id);

        return view('backend.pages.Posters.view_poster', compact('poster'));
    }
    // Display all posters

    // Client Review Functions
    // Display all client reviews
    public function show_client_reviews()
    {
        $reviews = ClientReview::latest()->paginate(10);

        return view('backend.pages.ClientReviews.client_review', compact('reviews'));
    }

    // Show add client review form
    public function show_add_client_reviews()
    {
        return view('backend.pages.ClientReviews.add_client_review');
    }

    // Store new client review
    public function store_client_reviews(Request $request)
    {
        $validated = $request->validate(ClientReview::rules());

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('client-reviews', 'public');
        }

        ClientReview::create($validated);

        return redirect()->route('backend.show_client_reviews')
            ->with('success', 'Client review created successfully.');
    }

    // Edit client review
    public function edit_client_review($id)
    {
        $review = ClientReview::findOrFail($id);

        return view('backend.pages.ClientReviews.edit_client_review', compact('review'));
    }

    // Update client review
    public function update_client_review(Request $request, $id)
    {
        $review = ClientReview::findOrFail($id);

        $validated = $request->validate(ClientReview::rules($id));

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($review->image) {
                Storage::disk('public')->delete($review->image);
            }
            $validated['image'] = $request->file('image')->store('client-reviews', 'public');
        } elseif ($request->has('remove_image') && $review->image) {
            Storage::disk('public')->delete($review->image);
            $validated['image'] = null;
        } else {
            $validated['image'] = $review->image;
        }

        $review->update($validated);

        return redirect()->route('backend.show_client_reviews')
            ->with('success', 'Client review updated successfully.');
    }

    // Delete client review
    public function destroy_client_review($id)
    {
        try {
            $review = ClientReview::findOrFail($id);

            // Delete image if exists
            if ($review->image) {
                Storage::disk('public')->delete($review->image);
            }

            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'Client review deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting client review: '.$e->getMessage(),
            ], 500);
        }
    }

    // Toggle client review status
    public function update_client_review_status(Request $request, $id)
    {
        $review = ClientReview::findOrFail($id);
        $review->is_active = $request->status == 'active';
        $review->save();

        return response()->json(['success' => true]);
    }

    // View client review details
    public function view_client_review($id)
    {
        $review = ClientReview::findOrFail($id);

        return view('backend.pages.ClientReviews.view_client_review', compact('review'));
    }
}
