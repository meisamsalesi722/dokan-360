@foreach ($categories as $category)

    <section class="sublist-column col">

        {{-- زیر دسته --}}
        <a href="{{ route('customer.products', [
            'category' => $category->slug,
            'search' => request()->search,
            'sort' => request()->sort,
            'min_price' => request()->min_price,
            'max_price' => request()->max_price,
            'brands' => request()->brands
        ]) }}"
           class="sub-category">

            {{ $category->name }}

        </a>


        {{-- زیر زیر دسته‌ها --}}
        @if ($category->children->count() > 0)

            @foreach ($category->children as $child)

                <a href="{{ route('customer.products', [
                    'category' => $child->slug,
                    'search' => request()->search,
                    'sort' => request()->sort,
                    'min_price' => request()->min_price,
                    'max_price' => request()->max_price,
                    'brands' => request()->brands
                ]) }}"
                   class="sub-sub-category">

                    {{ $child->name }}

                </a>

            @endforeach

        @endif

    </section>

@endforeach