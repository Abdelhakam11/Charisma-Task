<?php
require_once __DIR__ . '/vendor/autoload.php';

use Cartesian\Application\Command\GenerateCartesianProduct;
use Cartesian\Application\Dto\CartesianProductInput;
use Cartesian\Application\Validator\CartesianProductInputValidator;
use Cartesian\Domain\Service\CartesianProductGenerator;
use Cartesian\Domain\Exception\InvalidInputException;

// --- Track memory at start ---
echo "Memory at start: " . memory_get_usage() . " bytes" . PHP_EOL;

// --- Prepare large arrays ---
$array1 = range(1, 1000);
$array2 = range(1, 1000);

// --- Validate input ---
$validator = new CartesianProductInputValidator();
try {
    $validator->validate($array1, $array2);
} catch (InvalidInputException $e) {
    echo "Validation error: " . $e->getMessage() . PHP_EOL;
    exit;
}

// --- Create DTO ---
$dto = new CartesianProductInput(
    $array1,
    $array2,
    fn($combo) => implode('-', $combo)
);

// --- Create Command ---
$generator = new CartesianProductGenerator();
$command = new GenerateCartesianProduct($dto, $generator);

// --- Execute generator ---
echo "Processing combinations..." . PHP_EOL;

foreach ($command->execute() as $combo) {
    print_r($combo);
    echo " " . PHP_EOL;
}
// --- Track memory after execution ---
echo "Memory at end: " . memory_get_usage() . " bytes" . PHP_EOL;
echo "Peak memory usage: " . memory_get_peak_usage() . " bytes" . PHP_EOL;
