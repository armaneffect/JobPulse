    <header class="bg-white shadow-sm sticky top-0 z-50">
            <nav class="container mx-auto px-4 lg:px-6 py-4">
                <div class="flex justify-between items-center">
                    <!-- Logo -->
                    <a href="#" class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-600"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span class="font-bold text-2xl text-gray-900">JobPulse</span>
                    </a>

                    <!-- Desktop Nav -->
                    <div class="hidden lg:flex items-center space-x-8">
                        <a href="#" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Jobs</a>
                        <a href="#" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Companies</a>
                        <a href="#" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">About Us</a>
                        <a href="#" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Contact</a>
                    </div>

                    <!-- Auth buttons (Desktop) -->
                    <div class="hidden lg:flex items-center space-x-4">
                      @auth
                        <a href="{{route('dashboard')}}" class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">Dashboard</a>
                      @else
                        <a href="{{route('login')}}" class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">Log In</a>
                      @endauth
                        <a href="#" class="bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-300">Post a Job</a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="lg:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </nav>

             <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="lg:hidden" @click.away="mobileMenuOpen = false">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-100">Jobs</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-100">Companies</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-100">About Us</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-100">Contact</a>
                </div>
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="px-5 flex flex-col space-y-3">
                        @auth
         <a href="#" class="w-full text-center bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-300">Deshbord</a>

                        @else
                       <a href="{{route('login')}}" class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">Log In</a>
                        @endauth
                        <a href="#" class="w-full text-center bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-300">Post a Job</a>
                    </div>
                </div>
            </div>
        </header>