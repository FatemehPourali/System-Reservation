@php
    use App\Models\User;

    $user_role       = auth()->user()->role_id === User::User;
    $consultant_role = auth()->user()->role_id === User::Consultant;
@endphp

<div class="menu-list" dir="rtl">
    <nav class="navbar navbar-expand-lg navbar-light">
        <a class="d-xl-none d-lg-none" href="#">داشبورد</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav flex-column">
                <li class="nav-divider">

                </li>
                @if($user_role)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.dashboard') }}"
                           aria-expanded="true"><i class="fa fa-user-circle mr-2 mb-1"></i> داشبورد </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('appointments.userAppointment')}}" aria-controls="submenu-12">
                            <i class="fas fa-list mr-2 mb-1"></i> لیست رزرو ها
                        </a>
                    </li>
                @endif

                @if($consultant_role)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('consultant.dashboard') }}"
                           aria-expanded="true"><i class="fa fa-user-circle mr-2 mb-1"></i> داشبورد </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{route('consultant.Appointment')}}" aria-controls="submenu-12">
                            <i class="fas fa-list mr-2 mb-1"></i> لیست تمامیه رزرو ها
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       aria-expanded="true">
                        <i class="fas fa-power-off mr-2"></i>{{ __('خروج از حساب کاربری') }}
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </div>
    </nav>
</div>
<style>
    .menu-list {
        direction: rtl;
        text-align: right;
    }

    .menu-list .navbar-nav {
        align-items: flex-start;
    }

    .menu-list .nav-link {
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }

    .menu-list .nav-link i {
        margin-left: 10px;
        margin-right: 0;
    }
</style>

