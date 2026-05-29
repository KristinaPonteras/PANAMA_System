<x-guest-layout>

    <div class="min-h-screen flex">

        <!-- LEFT SIDE (BRANDING PANEL) -->
        <div class="hidden md:flex w-1/2 bg-green-600 text-white items-center justify-center p-10">
            <div>
                <h1 class="text-4xl font-bold">Pharmacy Management System</h1>
                <p class="mt-3 text-green-100">
                    Secure inventory, sales, and prescription management system.
                </p>

                <div class="mt-10 text-sm text-green-100">
                    ✔ Inventory Tracking <br>
                    ✔ Sales & POS System <br>
                    ✔ Secure Admin Access
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE (LOGIN FORM) -->
        <div class="w-full md:w-1/2 flex items-center justify-center bg-gray-50">

            <div class="w-full max-w-md bg-white p-10 rounded-2xl shadow-xl">

                <!-- HEADER (NO LARAVEL LOGO) -->
                <div class="text-center mb-8">
                    <div class="w-14 h-14 mx-auto bg-green-100 rounded-full flex items-center justify-center text-2xl">
                        💊
                    </div>

                    <h2 class="mt-3 text-2xl font-bold text-gray-800">
                        Welcome Back
                    </h2>

                    <p class="text-sm text-gray-500">
                        Sign in to continue
                    </p>
                </div>

                <!-- SESSION STATUS -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- EMAIL -->
                    <div>
                        <label class="text-sm text-gray-600">Email Address</label>
                        <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="block mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="text-sm text-gray-600">Password</label>
                        <x-text-input id="password" type="password" name="password" required
                            class="block mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- OPTIONS -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember"
                                class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-gray-600">Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-green-600 hover:underline">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                        LOG IN
                    </button>

                </form>

                <p class="text-xs text-center text-gray-400 mt-6">
                    © {{ date('Y') }} Pharmacy Management System
                </p>

            </div>
        </div>

    </div>

</x-guest-layout>