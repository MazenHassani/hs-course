<?php

namespace App\Http\Controllers;

use App\Jobs\Compress;
use App\Models\Book;
use App\Models\Image;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        //
        $books = Book::with('images')->latest()->paginate(5);
//        dd($books);
        return view('books.index',compact('books'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required',
            'pages' => 'required',
        ]);
        $request->merge(['user_id'=>auth()->id()]);
        $book = Book::create($request->all());
        $images = $request->file('files', []);
        $descriptions = $request->input('descriptions', []);
//        dd($images, $descriptions);
        for ($i = 0 ; $i < count($images) ; $i++)
        {
            $path = Storage::disk('public')->putFile('images', $images[$i]);
//            dd($path);
            $image = new Image();
            $image->org_path = $path;
            $image->book_id = $book->id;
            $image->description = $descriptions[$i];
            $image->save();
            Compress::dispatch($image);
        }

        return redirect()->route('books.index')
            ->with('success','Book created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function show(Book $book)
    {
        //
        return view('books.show',compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function edit(Book $book)
    {
        //
        if (! Gate::allows('update-book', $book)) {
            abort(403);
        }
        return view('books.edit',compact('book'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Book $book)
    {
        if (! Gate::allows('update-book', $book)) {
            abort(403);
        }
        //
        $request->validate([
            'name' => 'required',
            'pages' => 'required',
        ]);

        $book->update($request->all());

        return redirect()->route('books.index')
            ->with('success','Library updated successfully !!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function destroy(Book $book)
    {
        //
        if (! Gate::allows('update-book', $book)) {
            abort(403);
        }
        foreach ($book->images as $image){
            Storage::disk('public')->delete($image->org_path);
            Storage::disk('public')->delete($image->thumbnail_path);
            $image->delete();
        }
        $book->delete();

        return redirect()->route('books.index')
            ->with('success','Book deleted successfully');
    }
}
