<?php
function f($a,$b){}
function h(){try{call_user_func_array('f',['a'=>1]);}finally{echo "fin\n";}}
h();
