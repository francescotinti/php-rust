<?php
class A { function m() { return 1; } } $f = function() { return A::m(); }; try { var_dump($f()); } catch (Error $e) { echo $e->getMessage(); } $g = Closure::bind($f, new A, A::class); var_dump($g());
