<?php
spl_autoload_register(function($c){echo "L$c ";}); class C{const X=Q::Z;} try{new C;}catch(Error $e){echo $e->getMessage();} try{new C;echo 'again';}catch(Error $e){echo $e->getMessage();}
