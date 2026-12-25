<?php
class A { const C = "a"; } class Foo extends A { const C = "foo"; public $p = parent::C; public $e = E::X; } enum E { case X; } class Bar extends Foo { const C = "bar"; } var_dump((new Bar)->p, (new Bar)->e);
