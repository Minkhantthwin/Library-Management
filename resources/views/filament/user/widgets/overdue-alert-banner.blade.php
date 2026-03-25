<x-filament-widgets::widget>
    @php
        $overdueBooks = $this->getOverdueBooks();
    @endphp

    @if($overdueBooks->isNotEmpty() && ! $this->isDismissed())
        <div class="rounded-xl bg-danger-50 p-4 ring-1 ring-danger-200 dark:bg-danger-950/50 dark:ring-danger-800">
            <div class="flex gap-3">
                <div class="shrink-0 text-danger-500">
                    <x-filament::icon icon="heroicon-o-exclamation-triangle" class="h-6 w-6" />
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-sm font-semibold text-danger-800 dark:text-danger-200">
                        You have {{ $overdueBooks->count() }} overdue {{ Str::plural('book', $overdueBooks->count()) }}
                    </h3>
                    <ul class="mt-2 space-y-1 text-sm text-danger-700 dark:text-danger-300">
                        @foreach($overdueBooks as $borrow)
                            <li class="flex flex-col gap-0.5 sm:flex-row sm:gap-1">
                                <span class="font-medium">{{ $borrow->book->title }}</span>
                                <span class="text-danger-500 dark:text-danger-400">
                                    &mdash; overdue by {{ $borrow->due_date->diffForHumans(syntax: true) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-2 text-xs text-danger-600 dark:text-danger-400">
                        Please return these books as soon as possible.
                    </p>
                </div>
                <div class="shrink-0">
                    <button
                        type="button"
                        wire:click="dismiss"
                        class="rounded-lg p-1 text-danger-400 hover:text-danger-600 dark:hover:text-danger-300"
                    >
                        <x-filament::icon icon="heroicon-o-x-mark" class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-filament-widgets::widget>
