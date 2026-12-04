<?php
class K{function m($a,$b){return 1;} static function s(int $a,$b){return 1;}}
echo "before\n";
$f=[new K,'m']; $f(...['b'=>1]);
echo "after\n";
