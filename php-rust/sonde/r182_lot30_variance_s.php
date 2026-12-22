<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(int $x){}}
class B extends A{function m(Y|int $x){}}
echo "ok";
