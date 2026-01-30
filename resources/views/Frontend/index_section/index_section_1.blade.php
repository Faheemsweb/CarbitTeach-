<section id="updatedBannerSection" class="section__content">
    <div class="container">
        <div class="banner-grid">
            @php
                // Define static data for each banner position
                $bannerData = [
                    0 => [
                        'size' => 'large',
                        'image' =>
                            'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                        'alt' => 'Apple MacBook',
                        'description' =>
                            'The industry standard for creative professionals. Experience unmatched power and battery life with the revolutionary M-Series chips.',
                        'btn_text' => 'Shop MacBook',
                        'route' => '/shop-apple',
                    ],
                    1 => [
                        'size' => 'medium',
                        'image' =>
                            'https://images.unsplash.com/photo-1589561084283-930aa7b1ce50?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'alt' => 'HP Laptops',
                        'description' =>
                            'Innovation that adapts to you. From the ultra-light Spectre to the powerful Omen gaming series, HP delivers versatility.',
                        'btn_text' => 'Explore HP',
                        'route' => '/shop-hp',
                    ],
                    2 => [
                        'size' => 'medium',
                        'image' =>
                            'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'alt' => 'Dell XPS',
                        'description' =>
                            'Built for business, designed for performance. The choice for reliability with the XPS and Latitude lineups.',
                        'btn_text' => 'View Collection',
                        'route' => '/shop-dell',
                    ],
                    3 => [
                        'size' => 'small',
                        'image' =>
                            'https://images.unsplash.com/photo-1611078489935-0cb964de46d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                        'alt' => 'Lenovo ThinkPad',
                        'description' =>
                            'Smarter technology for all. Legendary durability with ThinkPad and flexible innovation with Yoga.',
                        'btn_text' => 'Shop Lenovo',
                        'route' => '/shop-lenovo',
                    ],
                    4 => [
                        'size' => 'small',
                        'image' =>
                            'https://images.unsplash.com/photo-1603302576837-37561b2e2302?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                        'alt' => 'Asus ROG',
                        'description' =>
                            'In search of incredible. Leading the gaming revolution with ROG and pushing boundaries with ZenBook.',
                        'btn_text' => 'View Asus',
                        'route' => '/shop-asus',
                    ],
                ];
            @endphp

            @foreach ($brands as $index => $brand)
                @if (isset($bannerData[$index]))
                    @php
                        $data = $bannerData[$index];
                    @endphp

                    <div class="banner-item {{ $data['size'] }}" data-slide="{{ $index }}">
                        <img class="banner-img" src="{{ $data['image'] }}" alt="{{ $data['alt'] }}">
                        <div class="banner-overlay">
                            {{-- Only brand name is dynamic --}}
                            @if ($index === 0)
                                <h2 class="banner-title">{{ $brand->name }}</h2>
                            @else
                                <h3 class="banner-title">{{ $brand->name }}</h3>
                            @endif
                            <p class="banner-subtitle">{{ $data['description'] }}</p>
                            <a href="{{ $data['route'] }}" class="banner-btn">{{ $data['btn_text'] }}</a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
