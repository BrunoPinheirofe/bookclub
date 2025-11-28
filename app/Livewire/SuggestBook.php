<?php

namespace App\Livewire;

use App\Models\Book;
use App\Services\GoogleBooksService;
use Flux\Flux;
use Livewire\Component;

class SuggestBook extends Component
{
    public string $query = "";
    public array $results = [];

    public function searchBooks(GoogleBooksService $googleBooksService)
    {
        $this->validate([
            'query' => 'required|min:3',
            ]);
         $this->results = $googleBooksService->searchBooks($this->query);

         if (empty($this->results)) {
            Flux::toast('Nenhum Livro encotrado cp',variant: "danger");
        }
    
    }

    public function selectBook($isbn){
        $selectedBookdata = collect($this->results)->firstWhere('isbn',$isbn);
        if(!$selectedBookdata){
            Flux::toast('Livro não encontrado',variant: "danger");
            return;
        }

        // logica para salvar livro caso ele nao exista no banco de dados

        $book = null;

        if(!empty($selectedBookdata->isbn)){
            $book = Book::where('isbn' ,$selectedBookdata->isbn)->first();
             
        }
        if(!$book){
            $book = Book::create([
                'title' => $selectedBookdata->title,
                'author' => $selectedBookdata->authors ? implode(', ',$selectedBookdata->authors) : 'Desconhecido',
                'isbn' => $selectedBookdata->isbn ?? null,
                'published_at' => $selectedBookdata->publishedDate ?? null,
                'thumbnail' => $selectedBookdata->thumbnail ?? null,
            ]);
        }
    }

    public function render()
    {
        return view('livewire.suggest-book');
    }
}
