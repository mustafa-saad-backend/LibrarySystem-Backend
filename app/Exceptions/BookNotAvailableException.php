<?php

namespace App\Exceptions;

use Exception;

class BookNotAvailableException extends Exception
{

    public function __construct(string $bookTitle)
    {
         parent::__construct(__('app.book_not_available',['title' => $bookTitle]));
    }
}
