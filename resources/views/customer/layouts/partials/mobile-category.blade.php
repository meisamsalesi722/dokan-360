@foreach ($categories as $category)

    <section class="sidebar-nav-item">
        <span class="sidebar-nav-item-title">
            <a href="{{ route('customer.products', ['category' => $category->slug]) }}"
                class="d-inline text-dark text-decoration-none">{{ $category->name }}</a>
            @if ($category->children->count() > 0)
                <i class="fa fa-angle-left"></i>
            @endif
        </span>

        @if ($category->children->count() > 0)
            <section class="sidebar-nav-sub-wrapper">
                @foreach ($category->children as $subCategory)
                    <section class="sidebar-nav-sub-item">
                        <span class="sidebar-nav-sub-item-title">
                            <a href="{{ route('customer.products', ['category' => $subCategory->slug]) }}"
                                class="text-dark text-decoration-none">{{ $subCategory->name }}</a>
                            @if ($subCategory->children->count() > 0)
                                <i class="fa fa-angle-left"></i>
                            @endif
                        </span>

                        @if ($subCategory->children->count() > 0)
                            <section class="sidebar-nav-sub-sub-wrapper">
                                @foreach ($subCategory->children as $childCategory)
                                    <section class="sidebar-nav-sub-sub-item">
                                        <a href="{{ route('customer.products', ['category' => $childCategory->slug]) }}">{{ $childCategory->name }}</a>
                                    </section>
                                @endforeach
                            </section>
                        @endif
                    </section>
                @endforeach
            </section>
        @endif
    </section>

@endforeach
