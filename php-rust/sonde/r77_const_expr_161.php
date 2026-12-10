<?php
class V9 { const A = B9::X; const C = [B9::class => B9::X, "k" => self::A]; const D = B9::{"X"}; const E = B9::{self::N}; const N = "X"; } class B9 { const X = 5; } var_dump(V9::C, V9::D, V9::E);
echo "Done\n";
