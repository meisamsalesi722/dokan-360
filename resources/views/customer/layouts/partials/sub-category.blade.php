<section class="sidebar-nav-sub-wrapper ps-2 py-1">

  <section class="sidebar-nav-sub-item">
@foreach ($categories as $category)
    <span class="sidebar-nav-sub-item-title " >
<a href="{{ route('customer.products' , ['category' => $category->slug ,'search' => request()->search , 'sort' => request()->sort , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}" class="d-inline" >{{ $category->name }}</a>
        @if ($category->children->count() > 0)

    <i class="fa fa-angle-left"></i>
    @endif
  </span>
    
    @include('customer.layouts.partials.sub-category', ['categories' => $category->children])
    @endforeach
  </section>

</section>
