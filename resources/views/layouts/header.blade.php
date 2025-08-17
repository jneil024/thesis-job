<header>
    <nav>
        <ul>
            @guest
                <!-- Guest Menu -->
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/about') }}">About</a></li>
                <li><a href="{{ url('/services') }}">Services</a></li>
                <li><a href="{{ url('/jobs') }}">Job Listings</a></li>
                <li><a href="{{ url('/contact') }}">Contact</a></li>
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            @else
                @if(Auth::user()->role === 'admin')
                    <!-- Admin Menu -->
                    <li><a href="{{ url('/admin/dashboard') }}">Admin Dashboard</a></li>
                    <li><a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <!-- User Menu -->
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
                    <li><a href="{{ url('/services') }}">Services</a></li>
                    <li><a href="{{ url('/jobs') }}">Job Listings</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                    <li class="dropdown">
                        <a href="#">Profile</a>
                        <div class="dropdown-content">
                            <a href="{{ url('/profile/edit') }}">Edit Profile</a>
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                        </div>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @endif
            @endguest
        </ul>
    </nav>
</header>
