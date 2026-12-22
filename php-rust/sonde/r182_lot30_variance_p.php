<?php
spl_autoload_register(function($c){echo "load $c\n"; if($c=="Y"){ class Y extends X{} }});
class X{}
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";
