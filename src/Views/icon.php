<?php

declare(strict_types=1);

function icon(string $name): string
{
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . '<use href="/assets/img/marca/icones.svg#' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '"></use></svg>';
}
