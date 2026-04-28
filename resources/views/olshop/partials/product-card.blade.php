<div class="col-6 col-md-4 col-lg-3 col-xl-2">
    <div class="product-card">
        @if($badge)
            <div class="product-badge">
                @if($badge === 'new')
                    <span class="badge-new">New</span>
                @else
                    <span class="badge-discount">{{ $badge }}</span>
                @endif
            </div>
        @endif
        <div class="product-actions">
            <button title="Wishlist"><i class="bi bi-heart"></i></button>
            <button title="Quick View"><i class="bi bi-eye"></i></button>
        </div>
        <div class="product-img-wrap">
            <img src="{{ asset('olshop/images/product-melon.png') }}" alt="{{ $name }}">
        </div>
        <div class="product-name"><a href="#">{{ $name }}</a></div>
        <div class="product-unit">{{ $unit }}</div>
        <div class="product-rating">
            @php
                $fullStars = floor($rating);
                $halfStar = ($rating - $fullStars) >= 0.5;
                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
            @endphp
            @for($i = 0; $i < $fullStars; $i++)
                <i class="bi bi-star-fill"></i>
            @endfor
            @if($halfStar)
                <i class="bi bi-star-half"></i>
            @endif
            @for($i = 0; $i < $emptyStars; $i++)
                <i class="bi bi-star"></i>
            @endfor
            <span>({{ number_format($rating, 1) }})</span>
        </div>
        <div class="product-price">
            <span class="price-current">${{ number_format($price, 2) }}</span>
            @if($oldPrice)
                <span class="price-old">${{ number_format($oldPrice, 2) }}</span>
            @endif
        </div>
        <button class="btn-add-cart" @if($id) id="{{ $id }}" @endif><i class="bi bi-cart-plus"></i> Add to Cart</button>
    </div>
</div>
