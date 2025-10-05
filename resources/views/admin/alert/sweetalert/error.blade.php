@if (session('swal-error'))
    <script>
      $(document).ready(function(){
        Swal.fire({
          title: 'خطا!',
          icon: 'error',
          text:'{{session('swal-error')}}',
          confirmButtonText: 'باشه'
        });
      });
    </script>
@endif