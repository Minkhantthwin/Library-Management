<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h2 class="text-lg font-bold tracking-tight sm:text-xl">
                    Welcome back, {{ auth()->user()->name }}!
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    @if(auth()->user()->student_id)
                        Student ID: {{ auth()->user()->student_id }} &middot;
                    @endif
                    {{ now()->format('l, F j, Y') }}
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                @php
                    $openAttendance = $this->getOpenAttendance();
                @endphp

                @if($openAttendance)
                    <span class="text-sm text-gray-500">
                        Clocked in {{ $openAttendance->clock_in->diffForHumans() }}
                    </span>
                    <x-filament::button color="danger" wire:click="clockOut">
                        Clock Out
                    </x-filament::button>
                @else
                    <x-filament::button wire:click="clockIn">
                        Clock In
                    </x-filament::button>
                @endif
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
