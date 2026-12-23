<?php
abstract class A { abstract function f(): string|false; function g(int|false $x): array|false { return false; } } class B extends A { function f(): string { return "x"; } function g(int|string|false $x): false { return false; } } var_dump((new B)->f(), (new B)->g(1));
