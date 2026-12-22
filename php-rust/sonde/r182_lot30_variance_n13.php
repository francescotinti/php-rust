<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{public static X $p;}
class B extends A{public static Y $p;}
echo "ok";
