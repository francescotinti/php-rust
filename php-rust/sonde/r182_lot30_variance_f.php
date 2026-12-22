<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{public X $p;}
class B extends A{public X $p;}
echo "ok";
