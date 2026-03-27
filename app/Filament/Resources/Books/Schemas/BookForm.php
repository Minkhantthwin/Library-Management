<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Book Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('isbn')
                            ->label('ISBN')
                            ->required()
                            ->maxLength(13)
                            ->unique(ignoreRecord: true),
                        Select::make('author_id')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('publisher')
                            ->maxLength(255),
                        TextInput::make('published_year')
                            ->label('Published Year')
                            ->numeric()
                            ->minValue(1000)
                            ->maxValue(date('Y')),
                    ]),
                Section::make('Inventory')
                    ->columns(2)
                    ->schema([
                        TextInput::make('total_copies')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(0),
                        TextInput::make('available_copies')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(0),
                    ]),
                Section::make('Cover Image')
                    ->schema([
                        FileUpload::make('cover_image')
                            ->image()
                            ->disk('public')
                            ->directory('book-covers')
                            ->visibility('public')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml']),
                    ]),
                Section::make('Additional Info')
                    ->schema([
                        Textarea::make('description')
                            ->columnSpanFull()
                            ->rows(4),
                    ]),
            ]);
    }
}
