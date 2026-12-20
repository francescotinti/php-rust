<?php
enum Foo { case A; function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } function __invoke() { return 3; } } echo Foo::A->x(), Foo::y(), (Foo::A)();
