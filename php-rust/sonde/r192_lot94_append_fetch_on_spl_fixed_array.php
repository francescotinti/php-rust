<?php
$f=new SplFixedArray(2); foreach([1,2,3,4,5] as $i) try{ switch($i){case 1:$x=&$f[null];break;case 3:$f[null][1]=1;break;case 4:$f[][1]=2;break;case 5: function t(&$q){echo "in\n";} t($f[]);} echo "ok$i\n"; }catch(Throwable $e){echo $i,get_class($e),$e->getMessage(),"\n";}
