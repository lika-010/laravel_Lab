<aside class="w-64 bg-gray-900 text-white min-h-screen p-6">

    <h1 class="mb-8 text-2xl font-bold">
        SMS
    </h1>

    <nav class="space-y-6">

        @foreach ($menus as $menu)

            {{-- Single Menu --}}
            @if (isset($menu['title']))

                <a href="{{ route($menu['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-gray-800">

                    <i class="{{ $menu['icon'] }}"></i>

                    <span>{{ $menu['title'] }}</span>

                </a>

            @endif

            {{-- Group Menu --}}
            @if (isset($menu['group']))

                <div>

                    <p class="mb-3 px-4 text-xs uppercase text-gray-400">
                        {{ $menu['group'] }}
                    </p>

                    <div class="space-y-2">

                        @foreach ($menu['items'] as $item)

                            <a href="{{ route($item['route']) }}"
                               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-gray-800">

                                <i class="{{ $item['icon'] }}"></i>

                                <span>{{ $item['title'] }}</span>

                            </a>

                        @endforeach

                    </div>

                </div>

            @endif

        @endforeach

    </nav>

</aside>