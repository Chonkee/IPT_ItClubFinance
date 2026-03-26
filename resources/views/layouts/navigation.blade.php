<nav class="bg-gray-800">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-white text-xl font-bold">IT Club Finance</a>
            </div>
            <div class="flex items-center space-x-4">
                @auth
                    <span>Welcome, {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white">Dashboard</a>
                    <a href="{{ route('members.index') }}" class="text-gray-300 hover:text-white">Members</a>
                    <a href="{{ route('fund-collections.index') }}" class="text-gray-300 hover:text-white">Collections</a>
                    <a href="{{ route('expenses.index') }}" class="text-gray-300 hover:text-white">Expenses</a>
                    <a href="{{ route('budgets.index') }}" class="text-gray-300 hover:text-white">Budgets</a>
                    <a href="{{ route('reports.financial') }}" class="text-gray-300 hover:text-white">Reports</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-300 hover:text-white">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="text-gray-300 hover:text-white">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
