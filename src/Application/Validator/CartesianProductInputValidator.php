<?php

namespace Cartesian\Application\Validator;

use Cartesian\Domain\Exception\InvalidInputException;

class CartesianProductInputValidator
{
    public function validate(...$arrays)
    {
        if (empty($arrays)) {
            throw new InvalidInputException("you have to pass at least one array");
        }

        foreach ($arrays as $i => $arr) {
            if (!is_array($arr)) {
                throw new InvalidInputException("Element at index {$i} is not an array.");
            }

            if (empty($arr)) {
                throw new InvalidInputException("Array at index {$i} cannot be empty.");
            }
        }
    }
}
