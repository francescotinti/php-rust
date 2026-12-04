<?php
function p($a,$b,$c=3){return 1;}
echo "before\n";
call_user_func_array('p',['b'=>1]);
echo "after\n";
