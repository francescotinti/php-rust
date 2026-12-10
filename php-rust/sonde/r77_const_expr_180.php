<?php
class Vy { const A = self::B ?? 1; const B = null; const C = self::A ?: self::B; const D = self::B?->x; const E = self::A ? self::A : self::B; const F = self::A && self::B; } var_dump(Vy::A, Vy::C, Vy::F);
echo "Done\n";
