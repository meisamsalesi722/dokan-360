@extends('admin.layouts.master')



@section('head-tag')
    <title>کوپن تخفیف</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">کوپن تخفیف</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>کوپن تخفیف</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.discount.copan.create')}}" class="btn btn-info btn-sm">ایجاد کوپن تخفیف</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>کد کوپن</th>
              <th>میزان تخفیف</th>
              <th>نوع تخفیف</th>
              <th>سقف تخفیف</th>
              <th>نوع کوپن</th>
              <th>تاریخ شروع</th>
              <th>تاریخ پایان</th>  
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>

          @foreach ($copans as $copan )
          
          <tbody>
            <tr>
              <th>{{ $loop->iteration }}</th>
              <td>{{ $copan->code }}</td>
              <td>{{ $copan->amount }}</td>
              <td>{{ $copan->amount_type == 0 ? 'درصدری' : 'عددی' }}</td>
              <td>{{ $copan->discount_ceiling   ?? '--'}}</td>
              <td>{{ $copan->type == 0 ? 'عمومی' : 'خصوصی' }}</td>
              <td>{{jalaliDate($copan->start_date) }}</td>
              <td>{{jalaliDate($copan->end_date) }}</td>
              <td class="width-16-rem text-left">
                
                <a href="{{ route('admin.market.discount.copan.edit' , $copan->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> ویرایش</a>
                <form class="d-inline" action="{{route('admin.market.discount.copan.destroy', $copan->id)}}" method="post">
                  @csrf
                  {{method_field('delete')}}
                  
                  <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i> حذف</button>
                </form>
                </td>
            </tr>
            
            @endforeach
            
          </tbody>
        </table>
      </section>

    </section>
  </section>
</section>
@endsection

@section('script')

@include('admin.alert.sweetalert.delete-confirm' , ['className' => 'delete'])
@endsection
