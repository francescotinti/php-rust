<?php
class A { function m() { $f = fn() => isset($this); $g = static fn() => isset($this); return [$f(), $g()]; } } var_dump((new A)->m());
