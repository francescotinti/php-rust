<?php
class Foo { private $bar = 1; } try { clone(new Foo, ["\0Foo\0bar" => "u"]); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { clone(new stdClass, ["\0" => 1]); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump((array)clone(new stdClass, ["a\0x" => 1, 5 => 2]));
