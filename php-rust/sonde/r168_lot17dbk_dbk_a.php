<?php
class Foo { public function __debugInfo() { return ["a" => 1, "\0*\0b" => 2, "\0Foo\0c" => 3, 7 => 4]; } } var_dump(new Foo);
