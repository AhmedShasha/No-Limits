<div class="product-rating">
    <span class="rating-icon">
         @if($avg >= 1)
            @for($i = 0; $i < floor($avg); $i++)
                <i class="fas fa-star"></i>
            @endfor
        @endif
        @if($avg - floor($avg) > 0)
            <i class="fas fa-star-half  @if(LaravelLocalization::getCurrentLocaleDirection() === 'rtl')  fa-flip-horizontal @endif"></i>
        @endif

         @for($i = 5; $i > ceil($avg); $i--)
            <i class="fal fa-star"></i>
        @endfor
    </span>
    <span class="rating-number"><span> {{$count}} </span> {{__('frontend.reviews')}}</span>
</div>
