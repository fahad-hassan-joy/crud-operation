<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        $filename = null;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            Image::read($request->file('image'))
                ->resize(300, 400)
                ->save(public_path('uploads/' . $filename));
        }

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price,
            'status' => $request->status,
            'image' => $filename,
        ]);

        return redirect()->route('books.index')->with('Success', 'Book is submitted successfully.');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $filename = $book->image;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            Image::read($request->file('image'))
                ->resize(300, 400)
                ->save(public_path('uploads/' . $filename));
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price,
            'status' => $request->status,
            'image' => $filename,
        ]);

        return redirect()->route('books.index')->with('Success', 'Book updated successfully.');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('Success', 'Book deleted successfully.');
    }
}