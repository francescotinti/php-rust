<?php
function r(&$x){} $v=1;$a=[&$v,2];unset($v);$n=0;call_user_func_array('r',array_slice($a,$n,1));echo 'ok';
