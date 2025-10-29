<?php

namespace Cartesian\Domain\Service;

use Generator;

class CartesianProductGenerator
{
    /**
     * Generates the Cartesian product using a generator.
     *
     * @param array $arrays
     * @param callable|null $callback
     * @return Generator
     */
    public function generate(array $arrays, ?callable $callback = null): Generator
    {
        if (empty($arrays)) {
            yield $callback ? $callback([]) : [];
            return;
        }

        if (count($arrays) === 1) {
            foreach ($arrays[0] as $item) {
                $combination = [$item];
                yield $callback ? $callback($combination) : $combination;
            }
            return;
        }

        $first = $arrays[0];
        $rest = array_slice($arrays, 1);

        foreach ($first as $value) {
            foreach ($this->generate($rest) as $product) {
                $combination = array_merge([$value], $product); // product is always array
                yield $callback ? $callback($combination) : $combination;
            }
        }
    }
}
