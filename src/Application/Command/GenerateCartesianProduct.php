<?php

namespace Cartesian\Application\Command;

use Cartesian\Application\Dto\CartesianProductInput;
use Cartesian\Domain\Service\CartesianProductGenerator;
use Generator;

class GenerateCartesianProduct
{
    public function __construct(
        private CartesianProductInput $dto,
        private CartesianProductGenerator $generator
    ) {}

    /**
     * Executes the command.
     *
     * @return Generator
     */
    public function execute(): Generator
    {
        yield from $this->generator->generate(
            $this->dto->arrays,
            $this->dto->callback
        );
    }
}
