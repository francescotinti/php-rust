<?php
class A {} class B {} $f = function (A $a) {}; $b = new B; foreach ([fn() => $f($b), fn() => $f->__invoke($b), fn() => call_user_func([$f, '__invoke'], $b), fn() => call_user_func($f, $b), fn() => $f->call(new A, $b), fn() => $f(...)($b)] as $i => $c) { try { $c(); } catch (Error $e) { echo $i, ' ', $e->getMessage(), "\n"; } }
