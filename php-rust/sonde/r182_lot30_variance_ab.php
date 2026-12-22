<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(object $x){}}
class B extends A{function m(Y $x){}}
echo "ok";
