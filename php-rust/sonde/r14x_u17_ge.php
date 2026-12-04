<?php
function ge($a,$b){yield 1;}
echo "before\n";
call_user_func_array('ge',['a'=>1]);
echo "after\n";
