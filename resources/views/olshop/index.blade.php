@extends('olshop.layouts.app')

@section('title', 'FoodMart - Fresh Grocery Store')

@section('content')

    <!-- ========== HERO SECTION ========== -->
    <section class="hero-section" id="hero">
        <div class="container">
            <div class="row g-3">
                <!-- Hero Main Banner -->
                <div class="col-lg-8">
                    <div class="hero-main">
                        <div class="hero-content" style="position:relative;z-index:2;">
                            <span class="badge-natural">100% Natural</span>
                            <h1>Fresh Smoothie<br>& Summer Juice</h1>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dignissim massa diam elementum.</p>
                            <a href="#" class="btn-shop" id="heroShopBtn">
                                SHOP NOW <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <img src="{{ asset('olshop/images/hero-smoothie.png') }}" alt="Fresh Smoothie" class="hero-img">
                    </div>
                </div>

                <!-- Hero Side Cards -->
                <div class="col-lg-4">
                    <div class="row g-3 h-100">
                        <div class="col-12">
                            <div class="hero-side-card card-green">
                                <span class="discount-badge">20% Off</span>
                                <h4>Fruits &<br>Vegetables</h4>
                                <a href="#" class="shop-link">Shop Collection <i class="bi bi-arrow-right"></i></a>
                                <img src="{{ asset('olshop/images/hero-fruits.png') }}" alt="Fruits & Vegetables" class="card-img">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="hero-side-card card-beige">
                                <span class="discount-badge">15% Off</span>
                                <h4>Baked Products</h4>
                                <a href="#" class="shop-link">Shop Collection <i class="bi bi-arrow-right"></i></a>
                                <img src="{{ asset('olshop/images/hero-baked.png') }}" alt="Baked Products" class="card-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CATEGORY SECTION ========== -->
    <section class="category-section" id="categories">
        <div class="container">
            <div class="section-title">
                <h2>Category</h2>
                <a href="#" class="view-all">View All Categories <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="category-card" id="catFruitsVegs">
                        <div class="cat-icon green"><i class="bi bi-tree"></i></div>
                        <h6>Fruits & Veges</h6>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="category-card" id="catBreads">
                        <div class="cat-icon orange"><i class="bi bi-cup-hot"></i></div>
                        <h6>Breads & Sweets</h6>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="category-card" id="catFrozen">
                        <div class="cat-icon blue"><i class="bi bi-snow"></i></div>
                        <h6>Frozen Foods</h6>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="category-card" id="catDairy">
                        <div class="cat-icon purple"><i class="bi bi-droplet"></i></div>
                        <h6>Dairy & Eggs</h6>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="category-card" id="catMeat">
                        <div class="cat-icon red"><i class="bi bi-egg-fried"></i></div>
                        <h6>Meat & Seafood</h6>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="category-card" id="catBeverages">
                        <div class="cat-icon yellow"><i class="bi bi-cup-straw"></i></div>
                        <h6>Beverages</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== NEWLY ARRIVED BRANDS ========== -->
    <section class="brand-section" id="brands">
        <div class="container">
            <div class="section-title">
                <h2>Newly Arrived Brands</h2>
                <a href="#" class="view-all">View All Brands <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="brand-slider">
                <div class="brand-card">
                    <div class="brand-logo"><i class="bi bi-shop"></i></div>
                    <div class="brand-info">
                        <h6>Honey best nectar</h6>
                        <p>you wish to get</p>
                    </div>
                </div>
                <div class="brand-card">
                    <div class="brand-logo"><i class="bi bi-flower1"></i></div>
                    <div class="brand-info">
                        <h6>Honey best nectar</h6>
                        <p>you wish to get</p>
                    </div>
                </div>
                <div class="brand-card">
                    <div class="brand-logo"><i class="bi bi-heart-pulse"></i></div>
                    <div class="brand-info">
                        <h6>Honey best nectar</h6>
                        <p>you wish to get</p>
                    </div>
                </div>
                <div class="brand-card">
                    <div class="brand-logo"><i class="bi bi-stars"></i></div>
                    <div class="brand-info">
                        <h6>Honey best nectar</h6>
                        <p>you wish to get</p>
                    </div>
                </div>
                <div class="brand-card">
                    <div class="brand-logo"><i class="bi bi-globe2"></i></div>
                    <div class="brand-info">
                        <h6>Honey best nectar</h6>
                        <p>you wish to get</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TRENDING PRODUCTS ========== -->
    <section class="product-section" id="trendingProducts">
        <div class="container">
            <div class="section-title">
                <div class="d-flex align-items-center gap-3">
                    <h2>Trending Products</h2>
                    <ul class="nav product-tabs d-none d-md-flex">
                        <li class="nav-item"><a class="nav-link active" href="#">All</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Fruits & Veges</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Juices</a></li>
                    </ul>
                </div>
                <div class="custom-nav">
                    <button id="trendPrev"><i class="bi bi-chevron-left"></i></button>
                    <button id="trendNext"><i class="bi bi-chevron-right"></i></button>
                </div>
            </div>

            <div class="row g-3">
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '500ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => 24.00, 'id' => 'addCart1'])
                @include('olshop.partials.product-card', ['badge' => '-15%', 'name' => 'Summer Fresh Melon', 'unit' => '1kg', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => 22.00, 'id' => 'addCart2'])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon Juice', 'unit' => '250ml', 'rating' => 5.0, 'price' => 18.00, 'oldPrice' => null, 'id' => 'addCart3'])
                @include('olshop.partials.product-card', ['badge' => '-20%', 'name' => 'Summer Fresh Melon Juice', 'unit' => '1L', 'rating' => 3.0, 'price' => 19.00, 'oldPrice' => 25.00, 'id' => 'addCart4'])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '500ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => 'addCart5'])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '750ml', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => 21.00, 'id' => 'addCart6'])
            </div>

            <!-- Second Row of Products -->
            <div class="row g-3 mt-1">
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon Juice', 'unit' => '300ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => '-10%', 'name' => 'Summer Fresh Melon Juice', 'unit' => '500ml', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => 20.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon Juice', 'unit' => '1kg', 'rating' => 5.0, 'price' => 19.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon Juice', 'unit' => '750ml', 'rating' => 3.5, 'price' => 18.00, 'oldPrice' => 23.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '500ml', 'rating' => 4.0, 'price' => 19.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon Juice', 'unit' => '1L', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
            </div>
        </div>
    </section>

    <!-- ========== PROMO BANNERS ========== -->
    <section class="promo-section" id="promos">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="promo-card promo-dark">
                        <div style="position:relative;z-index:2;">
                            <div class="promo-discount">Save 20% off</div>
                            <h3>Luxa Dark Chocolate</h3>
                            <a href="#" class="btn-shop" id="promoShop1">SHOP NOW <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <img src="{{ asset('olshop/images/product-chocolate.png') }}" alt="Dark Chocolate" class="promo-img">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="promo-card promo-light">
                        <div style="position:relative;z-index:2;">
                            <div class="promo-discount">Save 30% off</div>
                            <h3>Creamy Muffins</h3>
                            <a href="#" class="btn-shop" id="promoShop2">SHOP NOW <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <img src="{{ asset('olshop/images/product-muffins.png') }}" alt="Creamy Muffins" class="promo-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== BEST SELLING PRODUCTS ========== -->
    <section class="product-section" id="bestSelling">
        <div class="container">
            <div class="section-title">
                <h2>Best selling products</h2>
                <a href="#" class="view-all">View All Categories <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                @include('olshop.partials.product-card', ['badge' => '-12%', 'name' => 'Summer Fresh Melon Juice', 'unit' => '500ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => 22.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '1kg', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '750ml', 'rating' => 5.0, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '500ml', 'rating' => 4.5, 'price' => 19.00, 'oldPrice' => 24.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => '-18%', 'name' => 'Summer Fresh Melon Juice', 'unit' => '1L', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => 22.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '300ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
            </div>
        </div>
    </section>

    <!-- ========== DISCOUNT / NEWSLETTER SECTION ========== -->
    <section class="discount-section" id="discount">
        <div class="container">
            <div class="discount-banner">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2>Get <span>25% Discount</span><br>on your first<br>purchase</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec elementum posuere malesuada. At nibil in amet velit nisi.</p>
                    </div>
                    <div class="col-lg-5 offset-lg-1">
                        <div class="discount-form">
                            <label class="fw-semibold mb-2" style="font-size:0.9rem;">Name</label>
                            <input type="text" class="form-control" placeholder="Your name" id="discountName">
                            <label class="fw-semibold mb-2 mt-3" style="font-size:0.9rem;">Email</label>
                            <input type="email" class="form-control" placeholder="abc@email.com" id="discountEmail">
                            <label class="fw-semibold mb-2 mt-3" style="font-size:0.9rem;">Phone</label>
                            <input type="tel" class="form-control" placeholder="Subscribe to be the newsmember" id="discountPhone">
                            <button class="btn-submit mt-3" id="discountSubmit">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== MOST POPULAR PRODUCTS ========== -->
    <section class="product-section" id="popular">
        <div class="container">
            <div class="section-title">
                <h2>Most popular products</h2>
                <a href="#" class="view-all">View All Categories <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '500ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => 22.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => '-15%', 'name' => 'Summer Fresh Melon', 'unit' => '1kg', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => 21.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '250ml', 'rating' => 5.0, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '700ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => null, 'name' => 'Summer Fresh Melon', 'unit' => '500ml', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => 24.00, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => '-25%', 'name' => 'Summer Fresh Melon Juice', 'unit' => '1L', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => 24.00, 'id' => null])
            </div>
        </div>
    </section>

    <!-- ========== JUST ARRIVED ========== -->
    <section class="product-section" id="justArrived">
        <div class="container">
            <div class="section-title">
                <h2>Just arrived</h2>
                <a href="#" class="view-all">View All Categories <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon', 'unit' => '500ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon', 'unit' => '1kg', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '750ml', 'rating' => 5.0, 'price' => 19.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon', 'unit' => '300ml', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon', 'unit' => '500ml', 'rating' => 4.0, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
                @include('olshop.partials.product-card', ['badge' => 'new', 'name' => 'Summer Fresh Melon Juice', 'unit' => '1L', 'rating' => 4.5, 'price' => 18.00, 'oldPrice' => null, 'id' => null])
            </div>
        </div>
    </section>

    <!-- ========== BLOG SECTION ========== -->
    <section class="blog-section" id="blog">
        <div class="container">
            <div class="section-title">
                <h2>Our Recent Blog</h2>
                <a href="#" class="view-all">Read All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="blog-card">
                        <div class="blog-img-wrap">
                            <img src="{{ asset('olshop/images/blog-kids.png') }}" alt="Blog 1" class="blog-img">
                        </div>
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span class="tag">Fashion</span>
                                <span><i class="bi bi-calendar3 me-1"></i> 25 Apr 2026</span>
                            </div>
                            <h5><a href="#">Top 10 casual look ideas to dress up your kids</a></h5>
                            <p class="blog-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dignissim massa diam elementum habitant faucibus.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card">
                        <div class="blog-img-wrap">
                            <img src="{{ asset('olshop/images/blog-fashion.png') }}" alt="Blog 2" class="blog-img">
                        </div>
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span class="tag">Lifestyle</span>
                                <span><i class="bi bi-calendar3 me-1"></i> 22 Apr 2026</span>
                            </div>
                            <h5><a href="#">Latest trends of wearing street wears supremely</a></h5>
                            <p class="blog-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit. At lacu, rhoncus velit et ex.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card">
                        <div class="blog-img-wrap">
                            <img src="{{ asset('olshop/images/blog-women.png') }}" alt="Blog 3" class="blog-img">
                        </div>
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span class="tag">Fashion</span>
                                <span><i class="bi bi-calendar3 me-1"></i> 20 Apr 2026</span>
                            </div>
                            <h5><a href="#">10 Different Types of comfortable clothes ideas for women</a></h5>
                            <p class="blog-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque molestie lobortis dignit quas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== APP DOWNLOAD SECTION ========== -->
    <section class="app-section" id="app">
        <div class="container">
            <div class="app-content">
                <div class="flex-grow-1">
                    <div class="app-logo">
                        <i class="bi bi-cart3"></i>
                    </div>
                    <h3>Shop with foodmart App</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Augue erat dictumst turtur pretium symon. aliquam feugiat et ac dui et fringilla interdum amet mi. In adipiscing tincidunt amet in pellentesque faucibus dignissim. Augue volutpat aliquam.</p>
                    <div class="app-store-btns">
                        <a href="#" class="store-btn" id="appStoreBtn">
                            <i class="bi bi-apple"></i>
                            <div class="store-text">
                                <small>Download on the</small>
                                <span>App Store</span>
                            </div>
                        </a>
                        <a href="#" class="store-btn" id="googlePlayBtn">
                            <i class="bi bi-google-play"></i>
                            <div class="store-text">
                                <small>Get it on</small>
                                <span>Google Play</span>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="d-none d-lg-block">
                    <img src="{{ asset('olshop/images/app-mockup.png') }}" alt="FoodMart App" class="app-mockup-img">
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TAGS SECTION ========== -->
    <section class="tags-section" id="tags">
        <div class="container">
            <h6>People are also looking for</h6>
            <div class="tag-list">
                <a href="#">Aloe Allium Botanical</a>
                <a href="#">Argani Aromatherapy Curry</a>
                <a href="#">Daily Safety Uses</a>
                <a href="#">Fiobert Exotic Yogurt</a>
                <a href="#">Sweet Vanilla Yogurt</a>
                <a href="#">Green Turmeric Cooking</a>
                <a href="#">Marine Herbal Pangea</a>
                <a href="#">Close Flower Condly</a>
                <a href="#">Oilsem Handshake</a>
                <a href="#">Marine Handwash</a>
                <a href="#">Argani Aromatherapy Long</a>
                <a href="#">Daily Safety Usage</a>
                <a href="#">Fiobert Exotic Yogurt</a>
                <a href="#">Sweet Vanilla Yogurt</a>
                <a href="#">Oilsem Handshake</a>
                <a href="#">Close Delivery Cherry</a>
                <a href="#">Oilsem Handshake</a>
            </div>
        </div>
    </section>

    <!-- ========== FEATURES BAR ========== -->
    <section class="features-bar" id="features">
        <div class="container">
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-truck"></i></div>
                        <div>
                            <h6>Free delivery</h6>
                            <p>Lorem ipsum dolor sit amet, consect adipiscing elit sed do eiusmod.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h6>100% secure payment</h6>
                            <p>Lorem ipsum dolor sit amet, consect adipiscing elit sed do eiusmod.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-patch-check"></i></div>
                        <div>
                            <h6>Quality guarantee</h6>
                            <p>Lorem ipsum dolor sit amet, consect adipiscing elit sed do eiusmod.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-piggy-bank"></i></div>
                        <div>
                            <h6>Guaranteed savings</h6>
                            <p>Lorem ipsum dolor sit amet, consect adipiscing elit sed do eiusmod.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
