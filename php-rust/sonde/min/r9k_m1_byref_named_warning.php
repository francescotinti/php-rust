<?php
function r1(&$a){$a.='!';return $a;}
$x='q';
var_dump(call_user_func_array('r1',['a'=>$x]), $x);
