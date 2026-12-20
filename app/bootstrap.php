<?php
declare(strict_types=1);

// Common helpers. Database connection will be configured in a later step.
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
