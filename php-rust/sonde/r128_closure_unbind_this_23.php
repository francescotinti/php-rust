<?php
$c = function() { return $this->v; }; $u = Closure::bind($c, null); var_dump($u === null); class A { public $v = 5; } $b = Closure::bind($c, new A, A::class); var_dump($b()); $u2 = $b->bindTo(null); var_dump($u2 === null); $u3 = $b->bindTo(null, null); var_dump($u3 === null);
