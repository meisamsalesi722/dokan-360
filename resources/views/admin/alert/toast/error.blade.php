@if (session('toast-error'))
     <section class="toast" data-delay="5000">
      <section class="toast-body py-2 d-flex bg-danger text-white rounded mb-2">
        <strong class="ml-auto px-3">{{session('toast-error')}}</strong>
        <button type="button" class="mr-2 btn-close" data-bs-dismiss="toast" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </section>
     </section>

     <script>
      $(document).ready(function(){
        $('.toast').toast('show')
      })
     </script>
@endif