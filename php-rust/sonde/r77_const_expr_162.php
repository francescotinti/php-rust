<?php
class Va { const F = Va::m(...); const G = self::m(...); const H = parent::class ?? 1; static function m() { return 3; } public $cb = [self::class, "m"]; } class Vb extends Va { const I = parent::m(...); const J = parent::F; } echo (Va::F)(), (Va::G)(), (Vb::I)();
echo "Done\n";
