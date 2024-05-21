<?php

namespace App\Http\Controllers;

use App\Entities\Author;
use App\Entities\Book;
use App\Entities\Publisher;
use App\Http\Requests\Book\BookStoreRequest;
use App\Http\Resources\Book\BookResource;
use App\Services\PaginationService;
use Doctrine\ORM\EntityManagerInterface;
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected $em;
    protected $paginationService;

    public function __construct(EntityManagerInterface $em, PaginationService $paginationService)
    {
        $this->em = $em;
        $this->paginationService = $paginationService;
    }

    public function index(Request $request)
    {
        $queryBuilder = $this->em->getRepository(Book::class)->createQueryBuilder('p');
        $results = $this->paginationService->paginate($queryBuilder, $request);
        return BookResource::collection($results);
    }

    public function store(BookStoreRequest $request): BookResource
    {
        $validated = $request->validated();

        $author = $this->em->getRepository(Author::class)->find($validated['author_id']);
        $publisher = $this->em->getRepository(Publisher::class)->find($validated['publisher_id']);

        $book = new Book();
        $book->setTitle($validated['title']);
        $book->setDescription($validated['description']);
        $book->setPrice($validated['price']);
        $book->setAuthor($author);
        $book->setPublisher($publisher);

        $this->em->persist($book);
        $this->em->flush();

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
