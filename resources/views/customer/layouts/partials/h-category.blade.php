@foreach ($categories as $category)

    <section class="sublist-item">

        {{-- عنوان دسته اصلی --}}
        <section class="sublist-item-toggle">
            <a class="text-dark text-decoration-none" href="{{ route('customer.products', [
                'category' => $category->slug,
                'search' => request()->search,
                'sort' => request()->sort,
                'min_price' => request()->min_price,
                'max_price' => request()->max_price,
                'brands' => request()->brands
            ]) }}">
                {{ $category->name }}
            </a>
        </section>

        @if ($category->children->count() > 0)

            <section class="sublist-item-sublist">

                <section class="sublist-item-sublist-wrapper d-flex justify-content-around align-items-center">

                    @include(
                        'customer.layouts.partials.h-sub-category',
                        ['categories' => $category->children]
                    )

                </section>

            </section>

        @endif

    </section>

@endforeach