@if (session('toast-success'))
  <section class="toast bg-warning text-white rounded" data-delay="5000">
    <section class="toast-body py-2 d-flex  mb-2 justify-content-between" >

    <strong class="ml-auto px-3">{{session('toast-success')}}</strong>

    <button type="button" class="btn-close" style="font-size: 0.7rem" data-bs-dismiss="toast" aria-label="Close"></button>
  </section>
</section>

  <script>
    $(document).ready(function () {
    $('.toast').toast('show')
    })
  </script>

@endif