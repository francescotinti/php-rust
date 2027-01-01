<?php
spl_autoload_register(function($c){echo $c;eval("class $c{const V=1;}");}); class A{ const C1=K1::V; static $s=K2::V; public $p=K3::V; const C2=K4::V; static $s2=K5::V; public $p2=K6::V; } new A;
