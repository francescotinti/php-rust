<?php
class V4 { public $a = 1, $b = [1, 2], $c = self::X, $d = PHP_INT_SIZE * 2; static $s = ["k" => self::X]; const X = 10; public ?V4 $n = null; public int|string $u = "s"; protected static array $t = []; var $v = -1.5; public readonly int $r; } var_dump((new V4)->c, V4::$s);
echo "Done\n";
