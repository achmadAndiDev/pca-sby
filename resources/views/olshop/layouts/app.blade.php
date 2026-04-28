<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'FoodMart - Toko grocery online terlengkap. Belanja buah, sayur, daging, dan kebutuhan sehari-hari dengan harga terbaik.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodMart - Fresh Grocery Store')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('olshop/style.css') }}">
    @stack('styles')
</head>
<body>

    @include('olshop.partials.topbar')
    @include('olshop.partials.header')
    @include('olshop.partials.navbar')

    @yield('content')

    @include('olshop.partials.footer')

    <!-- ========== BACK TO TOP ========== -->
    <button class="back-to-top" id="backToTop">
        <i class="bi bi-chevron-up"></i>
    </button>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Sticky Header Shadow
        window.addEventListener('scroll', function() {
            const header = document.getElementById('mainHeader');
            const backToTop = document.getElementById('backToTop');

            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            // Back to top button visibility
            if (window.scrollY > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        // Back to top
        document.getElementById('backToTop').addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Scroll animation observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.product-card, .category-card, .blog-card, .feature-item').forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });

        // Add to cart button animation
        document.querySelectorAll('.btn-add-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check-lg"></i> Added!';
                this.style.background = '#4CAF50';
                this.style.color = '#fff';
                this.style.borderColor = '#4CAF50';
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                    this.style.color = '';
                    this.style.borderColor = '';
                }, 1500);
            });
        });

        // Product tab click handler
        document.querySelectorAll('.product-tabs .nav-link').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.product-tabs .nav-link').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
