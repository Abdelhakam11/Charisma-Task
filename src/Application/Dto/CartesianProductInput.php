<?php

namespace Cartesian\Application\Dto;

class CartesianProductInput
{
    public array $arrays;
    public $callback;

    public function __construct(...$params)
    {
        $last = end($params);
        if (is_callable($last)) {
            $this->callback = array_pop($params);
        } else {
            $this->callback = null;
        }

        $this->arrays = $params;
    }
}
