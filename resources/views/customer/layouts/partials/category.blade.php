@foreach ($categories as $category)
<span class="sidebar-nav-item-title">
<a href="{{ route('customer.products' , ['category' => $category->slug ,'search' => request()->search , 'sort' => '1' , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}" class="d-inline" >{{ $category->name }}</a>
@if ($category->children->count() > 0)
    
    <i class="fa fa-angle-left"></i>
    @endif
  </span>
@include('customer.layouts.partials.sub-category' , ['categories' => $category->children])
@endforeach