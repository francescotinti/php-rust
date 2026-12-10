<?php
class P { public function __construct(public readonly int $x, protected ?P $p = null, private(set) int $z = 0) {} public private(set) int $y = 1; final public const A = 1; public static ?P $s = null; final protected function q() {} }
echo "Done\n";
