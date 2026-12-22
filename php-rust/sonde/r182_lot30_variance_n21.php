<?php
spl_autoload_register(function($c){echo "load $c\n";});
trait T{ function m():Y{} }
class A{function m():X{}}
class B extends A{ use T; }
echo "ok";
