<div class="navbar-headr">
    <a href="/" class="navbar-brand">
        BikeShop
    </a>
</div>

<div class="navbar-collapse collape">
    <ul class="nav navbar-nav">
        <li><a href="/home">หน้าแรก</a></li>
        <li><a href="/product">ข้อมูลสินค้า</a></li>
        <li><a href="/category">ประเภทสินค้า</a></li>
        <li><a href="#">รายงาน</a></li>
        <li><a href="#">Niwat Waton 6306021622118</a></li>
    </ul>

    <ul class="nav navbar-nav navbar-right">

        @guest
            <li>
                <a class="dropdown-item" href="\login">ล็อกอิน</a>
            </li>
            <li>
                <a class="dropdown-item" href="\register">สมัครสมาชิก</a>
            </li>
        @else
            <li>
                <a href="{{ URL::to('cart/view') }}"> <i class="fa fa-shopping-cart"></i> ตะกร้า
                    <span class="label label-danger">
                        @if (Session::has('cart_items'))
                            {{ count(Session::get('cart_items')) }}
                        @else
                            {{ count([]) }}
                        @endif
                    </span>
                </a>
            </li>
            <li>
                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                    {{ Auth::user()->name }}
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                    {{ __('ออกจากระบบ') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

            </li>
        @endguest
    </ul>

</div>
