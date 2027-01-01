<?php
$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_intersect_key($a,[1,2,"k"=>1]);var_dump($r);
