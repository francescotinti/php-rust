<?php
class Vv { const CB = static function (int $x = 2, $y = [1]): int { $z = $x + 1; return $z * count($y); }; const CB2 = static function () { return static fn($q) => $q + 1; }; } echo (Vv::CB)(), (Vv::CB2)()(1);
echo "Done\n";
