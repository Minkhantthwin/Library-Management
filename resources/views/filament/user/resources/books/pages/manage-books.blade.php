<x-filament-panels::page>
    <div>
        {{-- Filters --}}
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem;">
            <x-filament::input.wrapper>
                <x-filament::input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search books, authors, ISBN..."
                />
            </x-filament::input.wrapper>

            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="category">
                    <option value="">All Categories</option>
                    @foreach (\App\Models\Category::orderBy('name')->get() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>

            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="author">
                    <option value="">All Authors</option>
                    @foreach (\App\Models\Author::orderBy('name')->get() as $auth)
                        <option value="{{ $auth->id }}">{{ $auth->name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>

        {{-- Book Cards Grid --}}
        @php $books = $this->getBooks(); @endphp

        @if ($books->isEmpty())
            <x-filament::section>
                <div style="display: flex; flex-direction: column; align-items: center; padding: 3rem 1rem;">
                    <x-filament::icon icon="heroicon-o-book-open" class="h-12 w-12 text-gray-400 dark:text-gray-500" />
                    <p class="text-lg font-medium text-gray-900 dark:text-white" style="margin-top: 1rem;">No books found</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400" style="margin-top: 0.25rem;">Try adjusting your search or filters.</p>
                </div>
            </x-filament::section>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
                @foreach ($books as $book)
                    <div style="display: flex; flex-direction: column; border-radius: 0.75rem; overflow: hidden; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);" class="bg-white ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        {{-- Cover Image --}}
                        <div style="position: relative; aspect-ratio: 2/3; overflow: hidden;" class="bg-gray-100 dark:bg-gray-800">
                            @if ($book->cover_image)
                                <img
                                    src="{{ asset('storage/' . $book->cover_image) }}"
                                    alt="{{ $book->title }}"
                                    style="width: 100%; height: 100%; object-fit: cover;"
                                />
                            @else
                                <div style="display: flex; width: 100%; height: 100%; align-items: center; justify-content: center;">
                                    <x-filament::icon icon="heroicon-o-book-open" class="h-12 w-12 text-gray-300 dark:text-gray-600" />
                                </div>
                            @endif

                            {{-- Availability Badge --}}
                            <div style="position: absolute; top: 0.5rem; right: 0.5rem;">
                                @if ($book->available_copies > 0)
                                    <span style="display: inline-block; border-radius: 9999px; padding: 2px 8px; font-size: 0.7rem; font-weight: 600; background: rgba(16, 185, 129, 0.9); color: white;">
                                        {{ $book->available_copies }} avail.
                                    </span>
                                @else
                                    <span style="display: inline-block; border-radius: 9999px; padding: 2px 8px; font-size: 0.7rem; font-weight: 600; background: rgba(239, 68, 68, 0.9); color: white;">
                                        Unavailable
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Book Info --}}
                        <div style="padding: 0.75rem; display: flex; flex-direction: column; flex: 1;">
                            <p class="text-gray-900 dark:text-white" style="font-size: 0.85rem; font-weight: 600; line-height: 1.25; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin: 0;" title="{{ $book->title }}">
                                {{ $book->title }}
                            </p>
                            <p class="text-gray-500 dark:text-gray-400" style="font-size: 0.75rem; margin: 0.25rem 0 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $book->author->name }}
                            </p>
                            <div style="margin-top: auto; padding-top: 0.5rem;">
                                <x-filament::badge size="sm">
                                    {{ $book->category->name }}
                                </x-filament::badge>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if ($books->hasPages())
                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.5rem; padding-top: 1rem;" class="border-t border-gray-200 dark:border-white/10">
                    <p class="text-sm text-gray-500 dark:text-gray-400" style="margin: 0;">
                        Showing {{ $books->firstItem() }}-{{ $books->lastItem() }} of {{ $books->total() }} books
                    </p>
                    <div style="display: flex; gap: 0.25rem;">
                        @if ($books->onFirstPage())
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 0.5rem; font-size: 0.875rem; cursor: default; opacity: 0.4;" class="text-gray-400 dark:text-gray-600">
                                &lsaquo;
                            </span>
                        @else
                            <button wire:click="previousPage" style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 0.5rem; font-size: 0.875rem; border: none; cursor: pointer;" class="text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5">
                                &lsaquo;
                            </button>
                        @endif

                        @foreach ($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                            @if ($page == $books->currentPage())
                                <span style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;" class="bg-primary-600 text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <button wire:click="gotoPage({{ $page }})" style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 0.5rem; font-size: 0.875rem; border: none; cursor: pointer; background: transparent;" class="text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5">
                                    {{ $page }}
                                </button>
                            @endif
                        @endforeach

                        @if ($books->hasMorePages())
                            <button wire:click="nextPage" style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 0.5rem; font-size: 0.875rem; border: none; cursor: pointer;" class="text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5">
                                &rsaquo;
                            </button>
                        @else
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 0.5rem; font-size: 0.875rem; cursor: default; opacity: 0.4;" class="text-gray-400 dark:text-gray-600">
                                &rsaquo;
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>
</x-filament-panels::page>
