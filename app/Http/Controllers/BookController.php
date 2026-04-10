<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;

class BookController extends Controller
{
    private function getBooks()
    {
        return [
            [
                'id' => 1,
                'slug' => 'membangun-masa-depan-digital',
                'title' => 'Membangun Masa Depan Digital',
                'author' => 'Dr. Sejahtera',
                'price' => 85000,
                'cover' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&q=80&w=600',
                'description' => 'Buku ini membahas bagaimana teknologi digital mengubah lanskap ekonomi dan sosial di masa depan. Cocok bagi para inovator dan pemikir masa depan.',
                'pages' => 210,
                'isbn' => '978-602-1234-56-7'
            ],
            [
                'id' => 2,
                'slug' => 'filosofi-hidup-bahagia',
                'title' => 'Filosofi Hidup Bahagia',
                'author' => 'Ahmad Dani',
                'price' => 72000,
                'cover' => 'https://images.unsplash.com/photo-1512820790803-73c18063f9cf?auto=format&fit=crop&q=80&w=600',
                'description' => 'Temukan ketenangan di tengah hiruk pikuk dunia modern melalui panduan praktis filosofi stoikisme yang diadaptasi untuk kehidupan sehari-hari.',
                'pages' => 180,
                'isbn' => '978-602-7654-32-1'
            ],
            [
                'id' => 3,
                'slug' => 'teknik-menulis-kreatif',
                'title' => 'Teknik Menulis Kreatif',
                'author' => 'Lestari Wahyuni',
                'price' => 95000,
                'cover' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=600',
                'description' => 'Panduan lengkap bagi penulis pemula untuk mengasah imajinasi dan merangkai kata-kata menjadi sebuah karya sastra yang memikat pembaca.',
                'pages' => 250,
                'isbn' => '978-602-9988-77-6'
            ],
        ];
    }

    public function index()
    {
        $books = $this->getBooks();
        return view('books.index', compact('books'));
    }

    public function show($slug)
    {
        $books = $this->getBooks();
        $book = collect($books)->firstWhere('slug', $slug);

        if (!$book) abort(404);

        return view('books.show', compact('book'));
    }
}
