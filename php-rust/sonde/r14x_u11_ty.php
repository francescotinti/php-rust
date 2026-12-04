<?php
function ty(int $a,string $b,$c=3){return 1;}
echo "before\n";
call_user_func_array('ty',['c'=>1,'a'=>'q']);
echo "after\n";
