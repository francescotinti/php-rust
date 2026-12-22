<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): iterable{}}
class B extends A{function m(): Y{}}
echo "ok";
