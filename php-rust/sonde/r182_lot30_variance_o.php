<?php
spl_autoload_register(function($c){echo "load $c\n";});
class X{}
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";
