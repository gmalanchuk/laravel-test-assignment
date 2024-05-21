<?php

namespace App\Http\Controllers;

use App\Entities\Author;
use App\Entities\Book;
use App\Entities\Publisher;
use App\Http\Requests\Book\BookStoreRequest;
use App\Http\Resources\Book\BookResource;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function index(Request $request)
    {
        $queryBuilder = $this->em->getRepository(Book::class)->createQueryBuilder('p');

        // Get the current page or 1
        $page = $request->query->getInt('page', 1);

        // Define how many items we want to be visible on each page
        $pageSize = 10;

        // Get our entities paginated
        $paginator = new Paginator($queryBuilder);

        // Get the current page results
        $currentPageResults = array_slice($paginator->getIterator()->getArrayCopy(), ($page-1)*$pageSize, $pageSize);

        // Create a new Laravel collection from the results and return
        return BookResource::collection(collect($currentPageResults));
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
