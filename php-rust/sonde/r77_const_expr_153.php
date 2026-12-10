<?php
enum Su: string { case H = "h"; case S = "s"; const D = self::H; const V = self::H->value . "x"; const N = self::S?->name; const ARR = [self::H->value => 1]; } class V3 { const C = Su::H; const D = Su::H->value; public $p = Su::S; public array $q = [Su::H, Su::D]; function f($a = Su::H, $b = Su::V, $c = Su::H->name) { return $b . $c; } } var_dump(Su::V, Su::N, Su::ARR, V3::D, (new V3)->f());
echo "Done\n";
