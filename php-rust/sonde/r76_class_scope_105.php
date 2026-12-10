<?php
enum En { case A; case B; const D = self::A; function f(): self { return self::B; } static function g(): static { return static::A; } } echo En::g()->name, En::D->f()->name;
echo "Done\n";
