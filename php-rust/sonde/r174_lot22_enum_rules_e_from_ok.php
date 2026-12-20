<?php
enum Foo { case A; static function from($v) { return 5; } } echo Foo::from(1);
