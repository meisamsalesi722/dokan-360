                <aside id="sidebar" class="sidebar col-md-3">
                  <section class="content-wrapper bg-white p-3 rounded-2 mb-3">
                        <!-- start sidebar nav-->
                        <section class="sidebar-nav">
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title"><a class="p-3" href="{{ route('customer.profile.orders') }}">سفارش های من</a></span>
                            </section>
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title"><a class="p-3" href="{{ route('customer.profile.my-compare') }}">لیست مقایسه های من</a></span>
                            </section>
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title"><a class="p-3" href="{{ route('customer.profile.my-tickets') }}">تیکت های من</a></span>
                            </section>
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title"><a class="p-3" href="{{route('customer.profile.my-addresses')}}">آدرس های من</a></span>
                            </section>
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title"><a class="p-3" href="{{ route('customer.profile.my-favorites') }}">لیست علاقه مندی</a></span>
                            </section>
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title"><a class="p-3" href="{{ route('customer.profile.profile') }}">ویرایش حساب</a></span>
                            </section>
                            <section class="sidebar-nav-item">
                                <span class="sidebar-nav-item-title">
                                    <form action="{{ route('auth.customer.logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="p-3 border-0 bg-transparent">خروج از حساب کاربری</button>
                                    </form>
                                </span>
                            </section>

                        </section>
                        <!--end sidebar nav-->
                    </section>  
                </aside>
