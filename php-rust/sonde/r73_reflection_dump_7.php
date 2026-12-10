<?php
class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = (new ReflectionMethod("K", "m"))->getParameters()[0]; var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";
