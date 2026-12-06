<?php
function hr(&$a,$b,$c){return 1;}
echo "#1 start\n";
call_user_func_array('hr',['a'=>1]);
echo "#2 not reached\n";
