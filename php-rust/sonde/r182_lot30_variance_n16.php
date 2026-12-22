<?php
spl_autoload_register(function($c){echo "load $c\n";});
interface J{const ?X C=null;}
class B implements J{const ?Y C=null;}
echo "ok";
