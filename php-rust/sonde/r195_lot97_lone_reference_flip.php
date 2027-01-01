<?php
$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_replace([],$a);var_dump($r);
