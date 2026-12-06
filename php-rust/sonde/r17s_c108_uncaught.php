<?php
function f($a,$b){}
$x=fn()=>f(...);
usort($GLOBALS['argv'],fn($p,$q)=>call_user_func_array($x(),[$p]));
$a=[2,1];usort($a,fn($p,$q)=>call_user_func_array($x(),[$p]));
