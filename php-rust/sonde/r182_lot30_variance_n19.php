<?php
spl_autoload_register(function($c){echo "load $c\n";});
function f(){ class B extends A{function m():Y{}} echo "in\n"; }
class A{function m():X{}}
echo "ok\n"; f(); echo "after";
