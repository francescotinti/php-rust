<?php
$a=[1,0,2];foreach($a as &$v);$z=array_filter($a);$v=9;echo json_encode([$a,$z]);
