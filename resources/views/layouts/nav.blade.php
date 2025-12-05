<nav class="nav" aria-label="แถบนำทาง">
    <div class="logo">
        <a href="{{ route('index') }}"><h2 style="color: white">ครัวคุณบีม</h2></a>
        <a href=""><h5 style="color: white">เกี่ยวกับเรา</h5></a>
    </div>
    <div class="actions">
        @guest
            @if (Route::has('login'))
                <li class="nav-item">
                    <a class="btn btn-success" href="{{ route('login') }}">{{ __('Login') }}</a>
                </li>
            @endif

            @if (Route::has('register'))
                <li class="nav-item">
                    <a class="btn btn-primary" href="{{ route('register') }}">{{ __('Register') }}</a>
                </li>
            @endif
        @else
            <li class="nav-item dropdown">
                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="color:white;">
                    {{ Auth::user()->name }}
                </a>

                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <a href="{{ route('app.booking.history') }}" class="dropdown-item">history</a>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        @endguest
    </div>
</nav>
