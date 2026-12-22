<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(Y $x){}}
class B extends A{function m(object $x){}}
echo "ok";
