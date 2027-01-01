<?php
function r(&$x){} $v=1;$a=[&$v,2];unset($v);call_user_func_array('r',array_slice($a,0,-1));call_user_func_array('r',array_slice($a,0,null));call_user_func_array('r',array_slice($a,-2,1));echo 'ok';
