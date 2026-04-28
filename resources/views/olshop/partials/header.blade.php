<!-- ========== MAIN HEADER ========== -->
<header class="main-header" id="mainHeader">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <!-- Logo -->
            <a href="{{ route('olshop.index') }}" class="logo-text" id="logo">
                FOOD<span>MART</span>
            </a>

            <!-- Category Dropdown -->
            <div class="category-dropdown d-none d-lg-block">
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" id="categoryDropdownBtn">
                        <i class="bi bi-grid-3x3-gap me-2"></i> All Categories
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Fruits & Vegetables</a></li>
                        <li><a class="dropdown-item" href="#">Breads & Bakery</a></li>
                        <li><a class="dropdown-item" href="#">Meat & Seafood</a></li>
                        <li><a class="dropdown-item" href="#">Dairy & Eggs</a></li>
                        <li><a class="dropdown-item" href="#">Beverages</a></li>
                        <li><a class="dropdown-item" href="#">Snacks & Sweets</a></li>
                    </ul>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="search-bar d-none d-md-flex">
                <input type="text" class="form-control" placeholder="Search for more than 20,000 products..." id="searchInput">
                <button class="btn btn-search" type="button" id="searchBtn">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <!-- Phone -->
            <div class="d-none d-xl-flex align-items-center gap-2">
                <i class="bi bi-telephone-fill text-success"></i>
                <span class="fw-semibold" style="font-size:0.9rem;">+880-34568888</span>
            </div>

            <!-- Header Actions -->
            <div class="header-actions d-flex align-items-center gap-1">
                <a href="#" class="action-item" id="wishlistBtn">
                    <i class="bi bi-heart"></i>
                </a>
                <a href="#" class="action-item" id="accountBtn">
                    <i class="bi bi-person"></i>
                </a>
                <a href="#" class="action-item" id="cartBtn">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-badge">3</span>
                    <span class="cart-total d-none d-lg-inline">$1,090.86</span>
                </a>
            </div>
        </div>
    </div>
</header>
