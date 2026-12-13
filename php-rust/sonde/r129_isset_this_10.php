<?php
class A { function m() { return function() { return empty($this) ? "e" : "o"; }; } } $c = (new A)->m(); echo $c(); $u = Closure::bind($c, null, A::class); var_dump($u);
