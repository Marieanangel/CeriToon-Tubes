<nav class="bg-indigo-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-white">
                    CeriToon
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('my-collection') }}" class="text-white hover:text-gray-200 font-medium">
                        My Collection
                    </a>
                    <a href="{{ route('wishlist') }}" class="text-white hover:text-gray-200 font-medium">
                        Wishlist
                    </a>
                    
                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center text-white hover:text-gray-200 font-medium focus:outline-none gap-2">
                            <div class="flex items-center gap-2">
                                @if(auth()->user()->avatar)
                                    <img src="{{ Str::startsWith(auth()->user()->avatar, ['http', 'https']) ? auth()->user()->avatar : Storage::url(auth()->user()->avatar) }}" 
                                         class="w-8 h-8 rounded-full object-cover border-2 border-white/20" 
                                         alt="{{ auth()->user()->name }}">
                                @endif
                                <span x-data="{{ json_encode(['name' => auth()->user()->name]) }}" 
                                      x-text="name.split(' ')[0]" 
                                      x-on:profile-updated.window="name = $event.detail.name"></span>
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 text-gray-700"
                             style="display: none;">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-white hover:text-gray-200 font-medium">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-white text-indigo-600 hover:bg-gray-100 px-4 py-2 rounded-lg font-medium transition-colors">
                        Register
                    </a>
                @endauth
                
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="/admin" class="text-white hover:text-gray-200 font-medium ml-4">
                        Admin
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>
