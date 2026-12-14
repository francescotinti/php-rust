<?php
declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S3 { public static int $ip = 123; public static $p; } t(function() { S3::$p = &S3::$ip; S3::$p = "x"; }); t(function() { var_dump(S3::$p, S3::$ip); });
