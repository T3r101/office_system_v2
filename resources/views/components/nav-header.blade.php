<header class="w-full bg-white border-b border-gray-200 shadow-md px-8 py-4 sticky top-0 z-50">
    <div class="flex items-center justify-center w-full">
        <!-- Centered Navigation Items -->
        <nav class="flex items-center justify-center gap-2">
            @php
                $isAdmin = auth()->user() && auth()->user()->role === 'admin';
                
                $navLinks = [
                    ['name' => 'Dashboard', 'route' => 'dashboard', 'bg' => 'bg-[#333333]', 'text' => 'text-white', 'adminOnly' => false],
                    ['name' => 'Import Excel', 'route' => 'import.excel', 'bg' => 'bg-teal-100', 'text' => 'text-teal-900', 'adminOnly' => false],
                    ['name' => 'Print Reports', 'route' => 'records.index', 'bg' => 'bg-teal-600', 'text' => 'text-white', 'adminOnly' => false],
                    ['name' => 'Transaction', 'route' => 'transactions.index', 'bg' => 'bg-green-600', 'text' => 'text-white', 'adminOnly' => false],
                    ['name' => 'Deposits', 'route' => 'deposits.index', 'bg' => 'bg-blue-600', 'text' => 'text-white', 'adminOnly' => false],
                    ['name' => 'Edit / Update', 'route' => 'admin.transactions.index', 'bg' => 'bg-yellow-400', 'text' => 'text-yellow-900', 'adminOnly' => true],
                    ['name' => 'Profile', 'route' => 'profile.edit', 'bg' => 'bg-purple-600', 'text' => 'text-white', 'adminOnly' => false],
                    ['name' => 'Access Control', 'route' => 'admin.access-control.index', 'bg' => 'bg-[#800000]', 'text' => 'text-white', 'adminOnly' => true],
                ];
            @endphp

            @foreach($navLinks as $link)
                @if(!$link['adminOnly'] || $isAdmin)
                    <a href="{{ route($link['route']) }}" 
                       class="w-[140px] h-[45px] flex items-center justify-center rounded-full text-[11px] font-extrabold uppercase tracking-tight transition-all text-center shadow-md border border-black/5 @if(request()->routeIs($link['route'])) bg-[#00695C] text-white shadow-lg ring-2 ring-teal-400/50 scale-105 font-black @else bg-[#88D8D0] text-slate-800 hover:brightness-105 active:scale-95 @endif">
                        {{ $link['name'] }}
                    </a>
                @endif
            @endforeach

            <!-- Logout Item -->
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" 
                        class="w-[140px] h-[45px] flex items-center justify-center rounded-full text-[11px] font-extrabold uppercase tracking-tight bg-red-600 text-white hover:bg-red-700 active:scale-95 transition-all text-center shadow-md border border-black/5">
                    Logout
                </button>
            </form>
        </nav>
    </div>
</header>