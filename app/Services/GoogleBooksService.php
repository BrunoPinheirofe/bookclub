<?php
namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleBooksService
{
    protected static $baseURL = 'https://www.googleapis.com/books/v1/volumes';

    public static function searchBooks($query, $maxResults = 10): array
    {
        $results = [];
        $response = Http::get(self::$baseURL, [
            'q' => $query,
            'maxResults' => $maxResults,
        ])->json();
        foreach ($response['items'] as $book) {
            $info = $book['volumeInfo'];


            $results[] = new Book([
                "title" => $info['title'] ?? 'N/A',
                "slug" => Str::slug($info['title'] ?? 'N/A'),
                "isbn" => self::extractISBN($info['industryIdentifiers'] ?? []),
                "author" => implode(', ', $info['authors'] ?? ['N/A']),
                "cover_image_url" => $info['imageLinks']['thumbnail'] ?? '',
                "description" => $info['description'] ?? 'N/A',
            ]);

        }
        return $results;
    }

    private static function extractISBN( array $identifiers): string
    {
        foreach ($identifiers as $id) {
            if($id['type'] === 'ISBN_13') return $id['identifier'];
        }
        return $identifiers[0]['identifier'] ?? 'N/A';
    }

}