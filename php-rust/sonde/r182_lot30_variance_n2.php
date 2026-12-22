<?php
namespace N;
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():\X{}}
class B extends A{function m():sub\Y{}}
echo "ok";
