<?php
date_default_timezone_set('Asia/Jakarta');

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}