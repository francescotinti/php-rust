<?php
$a = new class { function __call($n, $x) { yield 1; yield 2; } }; $c = $a->foo(...); foreach ($c() as $v) echo $v; echo "\n"; echo implode(",", iterator_to_array(call_user_func([$a, "bar"]))), "\n";
