<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::paginate(10);

        return view('books', compact('books'));
    }

    public function create(Request $request)
    {
        $authors = Author::orderBy('name')->get();

        if ($request->ajax()) {
            return view('books_form', compact('authors'));
        }

        return view('books_form', compact('authors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author_id' => 'required',
            'genre' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'publication_year' => 'required',
        ]);


        $filePath = null;

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();

            $filePath = $request->image->storeAs(
                'books',
                $fileName,
                'public'
            );
        }

        Book::create(array_merge($request->all(), ['image_path' => $filePath]));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Book added successfully.'
            ]);
        }

        return redirect()
            ->route('books')
            ->with('success', 'Book added successfully.');
    }

    public function edit($id, Request $request)
    {
        $book = Book::findOrFail($id);
        $authors = Author::orderBy('name')->get();

        if ($request->ajax()) {
            return view('books_form', compact('book', 'authors'));
        }

        return view('books_form', compact('book', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = [
            'title' => $request->title,
            'author_id' => $request->author_id,
            'genre' => $request->genre,
            'publication_year' => $request->publication_year,
        ];

        if ($request->hasFile('image')) {

            // Delete old image
            if ($book->image_path) {
                Storage::disk('public')->delete($book->image_path);
            }

            $fileName = time() . '.' . $request->image->extension();

            $data['image_path'] = $request->image->storeAs(
                'books',
                $fileName,
                'public'
            );
        }

        $book->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Book updated successfully.'
            ]);
        }

        return redirect()
            ->route('books')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy($id)
    {
        Book::findOrFail($id)->delete();

        return redirect()
            ->route('books')
            ->with('success', 'Book deleted successfully.');
    }
}
