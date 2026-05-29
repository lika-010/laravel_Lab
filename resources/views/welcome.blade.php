<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <a href="/" class="text-2xl font-bold text-primary">
                SMS
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white hover:bg-secondary">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full border border-primary px-5 py-2 text-sm font-semibold text-primary hover:bg-primary hover:text-white">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white hover:bg-secondary">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="mx-auto grid max-w-6xl gap-10 px-6 py-16 md:grid-cols-2 md:items-center">
            <div>
                <p class="mb-3 text-sm font-semibold uppercase tracking-wide text-secondary">
                    Laravel Practice Project
                </p>

                <h1 class="text-4xl font-bold leading-tight text-primary md:text-5xl">
                    Student Management System
                </h1>

                <p class="mt-5 text-lg text-gray-600">
                    Manage students, genders, dashboard data, and authentication in one Laravel application.
                </p>

                <div class="mt-8 flex gap-3">
                    <a href="{{ route('register') }}"
                       class="rounded-full bg-primary px-6 py-3 font-semibold text-white hover:bg-secondary">
                        Get Started
                    </a>

                    <a href="{{ route('login') }}"
                       class="rounded-full border border-gray-300 px-6 py-3 font-semibold text-gray-700 hover:bg-white">
                        Sign In
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="grid gap-4">
                    <div class="rounded-xl bg-gray-50 p-5">
                        <h3 class="font-semibold text-primary">Protected Dashboard</h3>
                        <p class="mt-1 text-sm text-gray-500">Only authenticated users can access SMS pages.</p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-5">
                        <h3 class="font-semibold text-primary">Student CRUD</h3>
                        <p class="mt-1 text-sm text-gray-500">Create, view, update, and delete student records.</p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-5">
                        <h3 class="font-semibold text-primary">Gender Management</h3>
                        <p class="mt-1 text-sm text-gray-500">Use Eloquent relationships with student data.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>