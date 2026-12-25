<?php
class Foo { const TABLE = "foo"; public $table = self::TABLE; } class Bar extends Foo { const TABLE = "bar"; } var_dump((new Bar)->table, (new Foo)->table); class Foo2 { const T = "foo"; public $t = self::T; protected $u = [self::T, 1]; } class Bar extends Foo2 { const T = "bar"; public $t = self::T; } class Baz extends Bar { const T = "baz"; } var_dump(new Baz, (new Bar)->t);
