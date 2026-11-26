<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Services/CartService.php';

function cartCountLabel(int $count): string
{
    return 'Sacola, ' . $count . ($count === 1 ? ' item' : ' itens');
}

function cartPositiveInt(mixed $value, string $error): int
{
    if ((!is_int($value) && !is_string($value)) || !preg_match('/\A[1-9][0-9]*\z/', (string) $value)) {
        throw new DomainException($error);
    }

    $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($number === false) {
        throw new DomainException($error);
    }

    return $number;
}
