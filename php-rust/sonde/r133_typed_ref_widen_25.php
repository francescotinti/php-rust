<?php
declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = unserialize('O:1:"A":2:{s:2:"fs";s:1:"5";s:1:"m";R:2;}'); $r = &$o->fs; try { $r = 5; } catch (Throwable $e) { echo get_class($e), " "; } var_dump($o->fs, $o->m); });
