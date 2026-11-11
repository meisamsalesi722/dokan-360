
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  @include('customer.layouts.head-tag')
  @yield('head-tag')
</head>


<body>

    @include('customer.layouts.header')

    
    
    <section class="container-xxl body-container">
      @include('customer.layouts.sidebar')
    </section>
    
    
    @include('admin.alert.alert-section.success')
    @include('admin.alert.alert-section.error')
    <main id="main-body-one-col" class="main-body">
      
      @yield('content')
      
    </main> 
    
    @include('customer.layouts.footer' )
    @include('customer.layouts.script')
    @yield('script')
    
    
    <section class="toast-wrapper flex-row-reverse position-fixed bottom-10 end-0" >
        @include('admin.alert.toast.success')
        @include('admin.alert.toast.error')
    </section>
    


</body>
</html>
