<?php
if (true) { class Vx { const A = 1; public $p = [self::A]; } function vx($a = Vx::A) { return $a; } } echo vx();
echo "Done\n";
