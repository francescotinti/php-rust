<?php
class T { public $p = 5; function m() { $n = "this"; var_dump($$n === $this, $$n->p); $f = fn() => $$n; var_dump($f() === $this); $g = function() use ($n) { return $$n; }; var_dump($g() === $this); $v = "n"; var_dump($$v); } } (new T)->m();
