<?php
class Vq { public function f(int $a = PHP_INT_MIN, float $b = -0.0, ?string $c = null, array $d = [PHP_INT_MAX => 1], bool $e = !true, $f = +1, $g = -PHP_INT_MAX - 1, $h = 0x10 | 0b11, $i = 1_000, $j = 1e3, $k = "a" . 1 . 1.5 . true) { return $k; } } echo (new Vq)->f();
echo "Done\n";
