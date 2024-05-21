<?php

namespace App\Http\Controllers;

use App\Entities\Author;
use App\Entities\Book;
use App\Entities\Publisher;
use App\Http\Requests\Book\BookStoreRequest;
use App\Http\Resources\Book\BookResource;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $em = app('em');
        $books = $em->getRepository(Book::class)->findAll();

        return BookResource::collection($books);
    }

    public function store(BookStoreRequest $request): BookResource
    {
        $validated = $request->validated();

        $em = app('em');

        $author = $em->getRepository(Author::class)->find($validated['author_id']);
        $publisher = $em->getRepository(Publisher::class)->find($validated['publisher_id']);

        $book = new Book();
        $book->setTitle($validated['title']);
        $book->setDescription($validated['description']);
        $book->setPrice($validated['price']);
        $book->setAuthor($author);
        $book->setPublisher($publisher);

        $em->persist($book);
        $em->flush();

        return new BookResource($book);
    }

    public function show($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
