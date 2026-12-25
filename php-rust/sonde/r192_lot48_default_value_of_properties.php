<?php
set_error_handler(function($n, $m) { echo "[$n:$m]\n"; return true; }); class T { public $v { get => 1; } public $w = 2 { get => $this->w; } public static $s; public static int $t; public static $u = 4; public int $x = 5; public int $f; function __construct(public $a = 42, public int $b = 1, public $c = 3 { get => 1; }) {} }
foreach (['v','w','s','t','u','x','f','a','b','c'] as $n) { $r = new ReflectionProperty('T', $n); echo $n, ':'; var_dump($r->hasDefaultValue()); var_dump($r->getDefaultValue()); }
