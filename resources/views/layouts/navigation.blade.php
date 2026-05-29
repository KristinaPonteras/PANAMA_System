<nav x-data="{ open: false }" class="bg-white border-b shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="flex items-center space-x-6">

                <!-- LOGO -->
                <a href="{{ route('dashboard') }}" class="font-bold text-green-600">
                    Pharmacy System
                </a>

                <!-- LINKS -->
                <div class="hidden sm:flex space-x-6">

                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-green-600">
                        Home
                    </a>

                    <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-green-600">
                        Products
                    </a>

                    <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-green-600">
                        Cart
                    </a>

                    @if(Auth::user() && Auth::user()->is_admin ?? false)
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-green-600">
                            Admin
                        </a>
                    @endif

                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">

                <span class="text-sm text-gray-600">
                    {{ Auth::user()->name }}
                </span>

                <!-- PROFILE -->
                <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-green-600">
                    Profile
                </a>

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-500 hover:text-red-700">
                        Logout
                    </button>
                </form>

            </div>

            <!-- MOBILE BUTTON -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open">
                    ☰
                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">

        <a href="{{ route('dashboard') }}" class="block">Home</a>
        <a href="{{ route('products.index') }}" class="block">Products</a>
        <a href="{{ route('cart.index') }}" class="block">Cart</a>

        @if(Auth::user() && Auth::user()->is_admin ?? false)
            <a href="{{ route('admin.dashboard') }}" class="block">Admin</a>
        @endif

        <a href="{{ route('profile.edit') }}" class="block">Profile</a>

    </div>

</nav>