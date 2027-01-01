<?php
$a=[1,0,2];foreach($a as &$v){}unset($v);$z=array_slice($a,0);$z[0]=7;echo json_encode([$a,$z]);
