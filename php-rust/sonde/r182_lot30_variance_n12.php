<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function __construct(X $x){}}
class B extends A{function __construct(Y $x){}}
echo "ok";
