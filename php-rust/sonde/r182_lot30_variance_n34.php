<?php
spl_autoload_register(function($c){echo "load $c\n";});
enum E{ case A; function m(): Y{} }
interface J{function m(): X;}
echo "ok";
