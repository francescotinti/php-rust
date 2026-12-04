<?php
#[\Deprecated]
function de($a,$b){return 1;}
echo "before\n";
call_user_func_array('de',['b'=>1]);
echo "after\n";
