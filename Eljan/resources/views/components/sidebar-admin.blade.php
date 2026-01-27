<aside class="w-64 bg-white min-h-screen border-r border-gray-200 fixed left-0 top-16 overflow-y-auto">
    <div class="p-6">
        <div class="text-xs font-semibold text-gray-500 mb-4 tracking-wider">ADMIN PORTAL</div>
        
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-charcoal text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                Admin Dashboard
            </a>
            
            <a href="{{ route('admin.bookings') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.bookings') ? 'bg-charcoal text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                Approve Bookings
            </a>
            
            <a href="{{ route('admin.tables') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.tables') ? 'bg-charcoal text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                Manage Tables
            </a>
            
            <a href="{{ route('admin.books') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.books') ? 'bg-charcoal text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                Loan Handover
            </a>
            
            <a href="{{ route('admin.books') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('admin.books') ? 'bg-charcoal text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                Library Inventory
            </a>
            
            <a href="#" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition text-gray-700 hover:bg-gray-100">
                Profile & Settings
            </a>
        </nav>
        
        <div class="mt-8 pt-6 border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-crimson text-sm font-medium hover:underline">
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>