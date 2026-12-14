<?php
declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S1 { static iterable $it = []; static ?array $a; } t(function() { S1::$a = &S1::$it; S1::$it = new ArrayIterator(); }); t(function() { var_dump(S1::$it); });
