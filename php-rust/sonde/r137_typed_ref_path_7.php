<?php
class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class C { public B $b; function __construct() { $this->b = new B; } function f() { $r = &$this->b->i; $r = "abc"; return $this->b->i; } } t(function() { var_dump((new C)->f()); });
