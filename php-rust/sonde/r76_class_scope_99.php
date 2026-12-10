<?php
class A { function f() { return [self::class, static::class, new self, new static, self::X, static::g()]; } const X = 1; static function g() { return 2; } } echo count((new A)->f());
echo "Done\n";
