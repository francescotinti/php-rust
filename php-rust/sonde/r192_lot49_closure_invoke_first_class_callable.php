<?php
$closure = function($a = 1) { return "OK$a"; }; $c2 = Closure::fromCallable([$closure, '__invoke']); echo $c2(3), "\n"; var_dump($c2 === $closure, $c2 == $closure);
$g9 = strlen(...); $h = $g9->__invoke(...); echo $h("abc"), "\n"; var_dump($h == $g9, $h === $g9); try { $g9->nope(...); } catch (Error $e) { echo $e->getMessage(), "\n"; }
class K { function m() { return 1; } static function s() { return 2; } } $k = new K; $f = $k->m(...); $f2 = $f->__invoke(...); var_dump($f2(), $f === $f2, (new ReflectionFunction($f2))->getName()); $x = [$f, '__invoke']; var_dump($x()); $y = Closure::fromCallable('K::s')->__invoke(...); var_dump($y());
