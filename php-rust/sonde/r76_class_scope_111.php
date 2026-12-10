<?php
class Ex { const A = self::class; const B = [self::A, Ex::class]; public $p = self::A; function f($x = self::B, $y = Ex::A) { return static::class; } } echo (new Ex)->f();
echo "Done\n";
