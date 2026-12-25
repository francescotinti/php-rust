<?php
class Foo { public $n = self::class; public $m = [self::class => 1]; public $s = __CLASS__; } class Bar extends Foo {} var_dump(new Bar);
