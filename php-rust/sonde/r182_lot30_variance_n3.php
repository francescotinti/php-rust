<?php
spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
class A{function m():X{}}
class B extends A{function m():Y{}}
var_dump((new B) instanceof A, class_exists("Y",false));
