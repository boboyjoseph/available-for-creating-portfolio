<x-filament-widgets::widget>
    <section class="space-y-4">
        <header>
            <h2 class="text-base font-semibold leading-6 text-gray-950 dark:text-white">Quick access</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Jump straight to a portfolio task.</p>
        </header>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($actions as $action)
                <a href="{{ $action['url'] }}" class="group flex min-h-24 items-center gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-primary-300 hover:shadow-md dark:border-white/10 dark:bg-gray-900 dark:hover:border-primary-700 sm:p-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">
                        <x-filament::icon :icon="$action['icon']" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block font-semibold text-gray-950 group-hover:text-primary-700 dark:text-white dark:group-hover:text-primary-300">{{ $action['label'] }}</span>
                        <span class="mt-1 block text-sm leading-5 text-gray-500 dark:text-gray-400">{{ $action['description'] }}</span>
                    </span>
                    <x-filament::icon icon="heroicon-m-arrow-up-right" class="ml-auto h-4 w-4 shrink-0 text-gray-400 transition group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                </a>
            @endforeach
        </div>
    </section>
</x-filament-widgets::widget>
