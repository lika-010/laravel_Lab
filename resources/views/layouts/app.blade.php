@php
    $menus = [
        [
            'title' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'fas fa-tachometer-alt',
        ],
        [
            'group' => 'Management',
            'items' => [
                [
                    'title' => 'Students',
                    'route' => 'students.index',
                    'icon' => 'fas fa-user-graduate',
                ],
                [
                    'title' => 'Genders',
                    'route' => 'genders.index',
                    'icon' => 'fas fa-venus-mars',
                ],
            ],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen flex-col md:flex-row">
        <x-sidebar :menus="$menus" />

        <div class="flex flex-1 flex-col overflow-hidden bg-white">
            <main class="h-screen flex-1 overflow-y-auto">
                <header class="mb-6 flex items-center justify-between border-b border-gray-300 p-6">
                    <button type="button"
                        onclick="toggleSidebar()"
                        class="text-xl text-primary transition-colors hover:text-secondary">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-600">
                            Welcome, {{ Auth::user()->name }}
                        </span>

                        <a href="{{ route('profile.edit') }}"
                           class="text-sm font-medium text-primary hover:text-secondary">
                            Profile
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="rounded-full bg-red-500 px-4 py-2 text-sm text-white transition hover:bg-red-600">
                                Logout
                            </button>
                        </form>
                    </div>
                </header>

                <div class="px-6">
                    <div class="mt-1 flex items-center gap-2 text-2xl font-semibold text-gray-800">
                        @hasSection('parent')
                            <span>@yield('parent')</span>
                        @endif

                        @hasSection('page')
                            <span>></span>
                            <span class="font-medium text-primary">@yield('page')</span>
                        @endif
                    </div>

                    <div class="mt-6 px-6">
                        @if (session('success'))
                            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                                {{ session('error') }}
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>