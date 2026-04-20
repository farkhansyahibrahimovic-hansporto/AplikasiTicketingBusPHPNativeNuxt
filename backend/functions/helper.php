<?php

function redirect($url)
{
    header("Location: $url");
    exit;
}

function formatRupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function post($key)
{
    return $_POST[$key] ?? null;
}

function get($key)
{
    return $_GET[$key] ?? null;
}
