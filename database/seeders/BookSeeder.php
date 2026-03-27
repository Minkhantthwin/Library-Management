<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $authors = Author::all();
        $categories = Category::all();

        Storage::disk('public')->makeDirectory('book-covers');

        Book::factory(30)
            ->recycle($authors)
            ->recycle($categories)
            ->create()
            ->each(function (Book $book) {
                $color = $this->generateColor($book->id);
                $svg = $this->generateBookCoverSvg($book->title, $book->author->name, $color);

                $filename = "book-covers/{$book->id}.svg";
                Storage::disk('public')->put($filename, $svg);

                $book->update(['cover_image' => $filename]);
            });
    }

    private function generateColor(int $seed): string
    {
        $colors = [
            '#1e3a5f', '#2d4a3e', '#5c2d2d', '#4a2d5c',
            '#2d4a5c', '#5c4a2d', '#3d2d5c', '#2d5c4a',
            '#5c2d4a', '#2d3d5c', '#4a5c2d', '#5c3d2d',
        ];

        return $colors[$seed % count($colors)];
    }

    private function generateBookCoverSvg(string $title, string $author, string $bgColor): string
    {
        $title = htmlspecialchars($title, ENT_XML1, 'UTF-8');
        $author = htmlspecialchars($author, ENT_XML1, 'UTF-8');

        $titleLines = $this->wrapText($title, 18);
        $titleSvg = '';
        $startY = 130 - (count($titleLines) - 1) * 14;
        foreach ($titleLines as $i => $line) {
            $y = $startY + ($i * 28);
            $titleSvg .= "<text x=\"100\" y=\"{$y}\" text-anchor=\"middle\" fill=\"#ffffff\" font-family=\"Georgia, serif\" font-size=\"18\" font-weight=\"bold\">{$line}</text>";
        }

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="200" height="300" viewBox="0 0 200 300">
          <rect width="200" height="300" fill="{$bgColor}" rx="4"/>
          <rect x="10" y="10" width="180" height="280" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1" rx="2"/>
          <line x1="20" y1="80" x2="180" y2="80" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
          <line x1="20" y1="220" x2="180" y2="220" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
          {$titleSvg}
          <text x="100" y="250" text-anchor="middle" fill="rgba(255,255,255,0.8)" font-family="Georgia, serif" font-size="12">{$author}</text>
          <rect x="70" y="265" width="60" height="2" fill="rgba(255,255,255,0.4)" rx="1"/>
        </svg>
        SVG;
    }

    /** @return list<string> */
    private function wrapText(string $text, int $maxChars): array
    {
        $words = explode(' ', $text);
        $lines = [];
        $currentLine = '';

        foreach ($words as $word) {
            if ($currentLine === '') {
                $currentLine = $word;
            } elseif (strlen($currentLine.' '.$word) <= $maxChars) {
                $currentLine .= ' '.$word;
            } else {
                $lines[] = $currentLine;
                $currentLine = $word;
            }
        }

        if ($currentLine !== '') {
            $lines[] = $currentLine;
        }

        return array_slice($lines, 0, 4);
    }
}
