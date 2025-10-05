@if (session('swal-success'))
    <script>
      $(document).ready(function(){
        Swal.fire({
          title: 'عملیات با موفقیت انجام شد',
          icon: 'success',
          text:'{{session('swal-success')}}',
          confirmButtonText: 'باشه'
        });
      });
    </script>
@endif