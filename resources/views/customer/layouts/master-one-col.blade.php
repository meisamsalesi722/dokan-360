<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  @include('customer.layouts.head-tag')
  @yield('head-tag')
</head>


<body>

    @include('customer.layouts.header')

    @include('admin.alert.alert-section.success')
    @include('admin.alert.alert-section.error')

  <main id="main-body-one-col" class="main-body">
  
  @yield('content')

  </main> 

  @include('customer.layouts.footer' )
  @include('customer.layouts.script')
  @yield('script')
</body>
</html>
