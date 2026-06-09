<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::paginate(10);

        return view('author', compact('authors'));
    }

    public function create(Request $request)
    {
        if ($request->ajax()) {
            return view('author_form');
        }

        return view('author_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Author::create([
            'name' => $request->name,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Author added successfully.'
            ]);
        }

        return redirect()->route('author')->with('success', 'Author added successfully.');
    }

     public function edit($id, Request $request)
    {
        $author = Author::findOrFail($id);

        if ($request->ajax()) {
            return view('author_form', compact('author'));
        }

        return view('author_form', compact('author'));
    }

    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);

        $author->update([
            'name' => $request->name,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Author updated successfully.'
            ]);
        }

        return redirect()
            ->route('author')
            ->with('success', 'Author updated successfully.');
    }

    public function destroy($id)
    {
        Author::findOrFail($id)->delete();

        return redirect()
            ->route('author')
            ->with('success', 'Author deleted successfully.');
    }
}
