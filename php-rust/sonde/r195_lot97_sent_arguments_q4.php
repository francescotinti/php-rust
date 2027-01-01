<?php
function ref(&$r){var_dump($r);} class Q{function f(){$a=[&$this];call_user_func_array('ref',$a);$b=$a;call_user_func_array('ref',$b);call_user_func_array('ref',array_merge($a));call_user_func_array('ref',array_slice($a,0));call_user_func_array('ref',array_values($a));}} (new Q)->f();
