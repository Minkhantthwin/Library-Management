<?php

namespace App\Filament\User\Resources\Books\Pages;

use App\Filament\User\Resources\Books\BookResource;
use App\Models\Book;
use Filament\Resources\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

class ManageBooks extends Page
{
    use WithPagination;

    protected static string $resource = BookResource::class;

    protected string $view = 'filament.user.resources.books.pages.manage-books';

    protected Width|string|null $maxContentWidth = Width::Full;

    #[Url]
    public string $search = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $author = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedAuthor(): void
    {
        $this->resetPage();
    }

    public function getBooks(): LengthAwarePaginator
    {
        return Book::query()
            ->with(['author', 'category'])
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                    ->orWhere('isbn', 'like', "%{$this->search}%")
                    ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$this->search}%"));
            }))
            ->when($this->category, fn ($query) => $query->where('category_id', $this->category))
            ->when($this->author, fn ($query) => $query->where('author_id', $this->author))
            ->orderBy('title')
            ->paginate(12);
    }
}
