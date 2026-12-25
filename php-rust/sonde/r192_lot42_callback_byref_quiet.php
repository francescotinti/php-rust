<?php
$arr=[1,2]; array_walk($arr, function(&$v, $k){ $v++; }); var_dump($arr); $q=[2,1]; usort($q, fn($a,$b)=>$a<=>$b); echo implode(',', $q), implode(',', array_map(fn($x)=>$x+1, [1])); function ref(&$r){} $z=1; call_user_func_array('ref', [&$z]); call_user_func('ref', 1); echo "end";
