<!-- ========== NAVIGATION ========== -->
<nav class="nav-bar d-none d-lg-block">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <ul class="nav" id="mainNav">
                <li class="nav-item"><a class="nav-link" href="#">Shop by Department</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Groceries</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Frozen</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Milk</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Accessories</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Vegan</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Bread</a></li>
                <li class="nav-item"><a class="nav-link highlight" href="#">Blog</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Nav Toggle -->
<nav class="navbar d-lg-none bg-white border-bottom">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" id="mobileMenuBtn">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Mobile Search -->
        <div class="search-bar d-flex d-md-none flex-grow-1 ms-3">
            <input type="text" class="form-control" placeholder="Search..." id="mobileSearchInput">
            <button class="btn btn-search" type="button" id="mobileSearchBtn">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title logo-text">FOOD<span>MART</span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="#">Groceries</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Frozen</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Milk</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Accessories</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Vegan</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Bread</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
        </ul>
    </div>
</div>
