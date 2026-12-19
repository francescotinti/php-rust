<?php
class Foo { public function __debugInfo() { return ["a" => 1, "\0*\0b" => 2, "\0Foo\0c" => 3]; } } print_r(new Foo); echo "\n";
