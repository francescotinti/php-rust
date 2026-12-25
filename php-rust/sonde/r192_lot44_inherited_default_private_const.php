<?php
class Foo { private const X = "px"; const Y = "y"; private $a = self::X; public $b = self::X . self::Y; function a() { return $this->a; } } class Bar extends Foo { const Y = "y2"; private $a = "child"; } $b = new Bar; var_dump($b->a(), $b->b, $b);
