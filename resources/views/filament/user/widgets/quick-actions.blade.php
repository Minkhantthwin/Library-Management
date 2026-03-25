<x-filament-widgets::widget>
    <x-filament::section heading="Quick Actions">
        <div class="space-y-3">
            <x-filament::link
                :href="\App\Filament\User\Resources\Books\BookResource::getUrl('index')"
                icon="heroicon-o-magnifying-glass"
            >
                Browse Books
            </x-filament::link>

            <x-filament::link
                :href="\App\Filament\User\Resources\Attendances\AttendanceResource::getUrl('index')"
                icon="heroicon-o-clock"
            >
                Attendance Log
            </x-filament::link>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
