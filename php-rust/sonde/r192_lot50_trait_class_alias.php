<?php
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static function f() { return 1; } }
var_dump(class_alias('T', 'A'));
foreach (get_declared_traits() as $n) { if (strlen($n) == 1) { echo $n; } }
echo "\n";
var_dump(trait_exists('A'), class_exists('A'), class_alias('Nope', 'B'), class_alias('T', 'A'));
class C { use A; }
var_dump(C::f());

