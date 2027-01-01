<?php
$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_intersect($a,[3,4]);var_dump($r);
