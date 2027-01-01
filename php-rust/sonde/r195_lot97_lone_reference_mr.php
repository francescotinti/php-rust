<?php
$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_merge_recursive($a,[1]);var_dump($r);
