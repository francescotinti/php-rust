<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{const ?X C=null;}
class B extends A{const ?Y C=null;}
echo "ok";
