<?php
trait T { public $p = self::C; public $q = [self::class]; } class Foo { use T; const C = "foo"; } class Bar extends Foo { const C = "bar"; } class Qux { use T; const C = "qux"; } var_dump((new Bar)->p, (new Bar)->q, (new Qux)->p, (new Qux)->q);
