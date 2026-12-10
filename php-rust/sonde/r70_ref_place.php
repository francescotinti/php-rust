<?php
function tw(array $a, $k = 0) { $a[] = 1; return count($a); } $arr = [1]; $f = 'tw'; $f(a: $arr); $f(k: 1, a: $arr); var_dump(count($arr)); $cp = $arr; $h = function(&$a) { $a[] = 'x'; }; $h(a: $arr); var_dump(count($arr), count($cp)); class Q { public $p = [1]; function go() { $f = function(&$z) { $z = 2; }; $f(z: $this->p); return $this->p; } } var_dump((new Q)->go());
