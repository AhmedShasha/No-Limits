<div class="cart-content-wrap">
    <div class="cart-header">
        <h2 class="header-title">{{ __('frontend.cart_review') }}</h2>
        <button class="cart-close sidebar-close"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-body">
        <ul class="cart-item-list">
            @foreach ($cart as $cartItem)
                <li class="cart-item">
                    <div class="item-img">
                        <a href="{{ route('product.details', is_null($cartItem->parent_id) ? $cartItem->code : $cartItem->parentProduct->code) }}">
                            <img src="{{ is_null($cartItem->parent_id) ? $cartItem->feature_image : $cartItem->parentProduct->feature_image }}"
                                alt="{{ is_null($cartItem->parent_id) ? $cartItem->name : $cartItem->parentProduct->name }}">
                        </a>
                        <button class="close-btn"
                            onclick="goTo('{{ route('cart.remove', is_null($cartItem->parent_id) ? $cartItem->code : $cartItem->parentProduct->code) }}')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="item-content">
                        @include('frontend.shared.rate', [
                            'avg' => is_null($cartItem->parent_id)
                                ? $cartItem->reviews_avg_rate
                                : $cartItem->parentProduct->reviews_avg_rate,
                            'count' => is_null($cartItem->parent_id)
                                ? $cartItem->reviews_count
                                : $cartItem->parentProduct->reviews_count,
                        ])
                        <h3 class="item-title">
                            <a href="{{ route('product.details', is_null($cartItem->parent_id) ? $cartItem->code : $cartItem->parentProduct->code) }}">
                                {{ is_null($cartItem->parent_id) ? $cartItem->name : $cartItem->parentProduct->name }}
                            </a>
                        </h3>
                        @if ($cartItem->isStandAloneProduct() || $cartItem->isSimple())
                            <div class="item-price">{{ $cartItem->displayed_price_after_sale }}</div>
                        @else
                            @if ($cartItem->childs->first())
                                @php
                                    $unitPrice = optional($cartItem->childs->first())->childPrice(false);
                                    $price = $cartItem->applyFlashSale($unitPrice);
                                    $price = sprintf(
                                        '%s %s',
                                        isRtl() ? $price : currency_symbol(active_currency()->currency),
                                        isRtl() ? currency_symbol(active_currency()->currency) : $price,
                                    );
                                @endphp
                                <div class="item-price">{{ $price }}</div>
                            @else
                                <div class="item-price">{{ $cartItem->displayed_price_after_sale }}</div>
                            @endif
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="cart-footer">
        <div class="group-btn">
            <a href="{{ route('cart') }}" class="axil-btn btn-bg-primary viewcart-btn">{{ __('frontend.view_cart') }}</a>
            <a href="{{ route('checkout') }}" class="axil-btn btn-bg-secondary checkout-btn">{{ __('frontend.checkout') }}</a>
        </div>
    </div>
</div>