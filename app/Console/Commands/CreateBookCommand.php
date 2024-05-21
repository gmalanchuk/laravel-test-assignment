<?php

namespace App\Console\Commands;

use App\Entities\Author;
use App\Entities\Book;
use App\Entities\Publisher;
use Illuminate\Console\Command;

class CreateBookCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'book:create {title} {description} {price} {author_id} {publisher_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new book';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $em = app('em');

        $author = $em->getRepository(Author::class)->find($this->argument('author_id'));
        $publisher = $em->getRepository(Publisher::class)->find($this->argument('publisher_id'));

        $book = new Book();
        $book->setTitle($this->argument('title'));
        $book->setDescription($this->argument('description'));
        $book->setPrice($this->argument('price'));
        $book->setAuthor($author);
        $book->setPublisher($publisher);

        $em->persist($book);
        $em->flush();

        $this->info('Book created successfully!');

        return Command::SUCCESS;
    }
}
