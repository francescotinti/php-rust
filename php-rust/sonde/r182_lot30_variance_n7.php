<?php
spl_autoload_register(function($c){echo "load $c\n";});
abstract class A{abstract function m():X;}
class B extends A{function m():Y{}}
echo "ok";
