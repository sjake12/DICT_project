<?php

namespace App\Http\Controllers;

use App\Models\Movies;
use App\Models\Author;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movies::paginate(10);

        return view('movies', compact('movies'));
    }

    public function create(Request $request)
    {
        $authors = Author::orderBy('name')->get();

        if ($request->ajax()) {
            return view('movies_form', compact('authors'));
        }

        return view('movies_form', compact('authors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'author_id' => 'required',
            'synopsis' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $filePath = null;

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();

            $filePath = $request->image->storeAs(
                'movies',
                $fileName,
                'public'
            );
        }


        Movies::create([
            'title' => $request->title,
            'description' => $request->description,
            'author_id' => $request->author_id,
            'synopsis' => $request->synopsis,
            'image_path' => $filePath,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Movie added successfully.'
            ]);
        }

        return redirect()
            ->route('movies')
            ->with('success', 'Book added successfully.');
    }

    public function edit($id, Request $request)
    {
        $movie = Movies::findOrFail($id);
        $authors = Author::orderBy('name')->get();

        if ($request->ajax()) {
            return view('movies_form', compact('movie', 'authors'));
        }

        return view('movies_form', compact('movie', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $movie = Movies::findOrFail($id);

        $movie->title = $request->title;
        $movie->description = $request->description;
        $movie->author_id = $request->author_id;
        $movie->synopsis = $request->synopsis;

        if ($request->hasFile('image')) {

            // Delete old image
            if ($movie->image_path) {
                Storage::disk('public')->delete($movie->image_path);
            }

            $movie->image_path = $request->file('image')
                ->store('movies', 'public');
        }

        $movie->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Movie updated successfully.'
            ]);
        }

        return redirect()
            ->route('movies')
            ->with('success', 'Movie updated successfully.');
    }

    public function destroy($id)
    {
        Movies::findOrFail($id)->delete();

        return redirect()
            ->route('movies')
            ->with('success', 'Book deleted successfully.');
    }
}
