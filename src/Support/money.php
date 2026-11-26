<?php

declare(strict_types=1);

function priceInCents(string $decimal): int
{
    return (int) str_replace('.', '', $decimal);
}

function centsToDecimal(int $cents): string
{
    return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function formatCents(int $cents): string
{
    return formatDecimal(centsToDecimal($cents));
}

function formatDecimal(string $decimal): string
{
    [$integer, $fraction] = array_pad(explode('.', $decimal, 2), 2, '00');
    $whole = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $integer);

    return 'R$ ' . $whole . ',' . $fraction;
}
