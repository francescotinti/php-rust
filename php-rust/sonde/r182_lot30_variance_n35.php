<?php
spl_autoload_register(function($c){echo "load $c\n";});
interface J{function m(): X;}
enum E implements J{ case A; function m(): Y{} }
echo "ok";
