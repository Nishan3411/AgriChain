<nav class="navbar">
    <div class="navbar-container">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="navbar-brand">
            <img src="{{ asset('img/agrichain-logo.png') }}" alt="AgriChain Logo" class="navbar-logo">
            <span class="navbar-title">AgriChain</span>
        </a>

        <!-- Center Links -->
        <ul class="navbar-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="{{ route('contact.index') }}">Contact</a></li>

            @if(session('admin_id'))
                <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                <li><a href="{{ route('contact.messages') }}">Messages</a></li>
            @elseif(session('farmer_id'))
                <li><a href="{{ route('farmer.dashboard') }}">Farmer Dashboard</a></li>
            @elseif(session('consumer_id'))
                <li><a href="{{ route('consumer.dashboard') }}">Consumer Dashboard</a></li>
                <li><a href="{{ route('tracking') }}">Track Orders</a></li>
            @endif
        </ul>

        <!-- Right Corner: Profile Dropdown -->
        <div class="navbar-right">
            @if(session('admin_id'))
                <div class="dropdown">
                    <button class="dropbtn">Welcome, Admin ▾</button>
                    <div class="dropdown-content">
                        <a href="#">Profile</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-logout">Logout</button>
                        </form>
                    </div>
                </div>
            @elseif(session('farmer_id'))
                <div class="dropdown">
                    <button class="dropbtn">Welcome, Farmer ▾</button>
                    <div class="dropdown-content">
                        <a href="#">Profile</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-logout">Logout</button>
                        </form>
                    </div>
                </div>
            @elseif(session('consumer_id'))
                <div class="dropdown">
                    <button class="dropbtn">Welcome, Consumer ▾</button>
                    <div class="dropdown-content">
                        <a href="#">Profile</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-logout">Logout</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</nav>
