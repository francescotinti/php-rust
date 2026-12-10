<?php
abstract class Pd { static function f() { return static::class; } const C = [self::class]; } echo count(Pd::C);
echo "Done\n";
