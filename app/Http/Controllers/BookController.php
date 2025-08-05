<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query();

        if ($request->has('category') && $request->category) {
            $books->whereHas('categories', function ($query) use ($request) {
                $query->where('categories.id', $request->category);
            });
        }

        if ($request->has('title') && $request->title) {
            $books->where('title', 'like', '%' . $request->title . '%');
        }

        $books = $books->with('categories')->get();
        $categories = Category::all();

        return view('book', compact('books', 'categories'));
    }

    public function add()
    {
        $categories = Category::all();
        return view('book-add', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_code' => 'required|unique:books|max:100',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $newName = null;

        if ($request->file('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $newName = $request->title . '-' . now()->timestamp . '.' . $extension;
            $request->file('image')->storeAs('cover', $newName, 'public');
        }

        $book = Book::create([
            'book_code' => $request->book_code,
            'title' => $request->title,
            'author' => $request->author,
            'cover' => $newName,
        ]);

        if ($request->categories) {
            $book->categories()->sync($request->categories);
        }

        return redirect('book')->with('status', 'New book added successfully');
    }

    public function edit($slug)
    {
        $books = Book::where('slug', $slug)->first();
        $categories = Category::all();
        return view('book-edit', compact('books', 'categories'));
    }

    public function update(Request $request, $slug)
    {
        $books = Book::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'book_code' => 'required|max:100|unique:books,book_code,' . $books->id,
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->file('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $newName = $request->title . '-' . now()->timestamp . '.' . $extension;
            $request->file('image')->storeAs('cover', $newName, 'public');
            $books->cover = $newName;
        }

        $books->book_code = $request->book_code;
        $books->title = $request->title;
        $books->author = $request->author;
        $books->save();

        if ($request->categories) {
            $books->categories()->sync($request->categories);
        }

        return redirect('book')->with('status', 'Book updated successfully');
    }

    public function delete($slug)
    {
        $books = Book::where('slug', $slug)->first();
        return view('book-delete', ['books' => $books]);
    }

    public function destroy($slug)
    {
        $books = Book::where('slug', $slug)->first();
        $books->delete();
        return redirect('book')->with('status', 'Book deleted successfully');
    }

    public function deleted()
    {
        $deletedBooks = Book::onlyTrashed()->get();
        return view('book-deleted-list', ['deletedBooks' => $deletedBooks]);
    }

    public function restore($slug)
    {
        $books = Book::withTrashed()->where('slug', $slug)->first();
        $books->restore();
        return redirect('book')->with('status', 'Book has been restored');
    }
}
