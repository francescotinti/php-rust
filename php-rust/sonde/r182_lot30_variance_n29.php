<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(X ...$a){}}
class B extends A{function m(Y ...$a){}}
echo "ok";
