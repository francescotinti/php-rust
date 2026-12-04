<?php
function f(int $a,$b,int $c=0){}
call_user_func_array('f',['c'=>"x",'a'=>1]);
