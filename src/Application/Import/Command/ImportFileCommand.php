<?php

namespace App\Application\Import\Command;

use App\Application\Command;

readonly class ImportFileCommand implements Command
{
    public function __construct(
        public string $url
    ) {
    }
}
