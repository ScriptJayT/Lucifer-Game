<?php namespace Lucifer\Exceptions;

use \Exception;

class DevNotInitException extends Exception {
    public function __construct(string $message) {
        parent::__construct("Not init: {$message}");
    }
}