<?php
class A { function m() { return function() { return isset($this); }; } } $c = (new A)->m(); var_dump($c()); $u = $c->bindTo(null); var_dump($u);
