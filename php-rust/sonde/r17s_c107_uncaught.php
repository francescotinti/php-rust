<?php
class D{function __destruct(){echo "dtor\n";}}
function f($a,$b){}
function h(){call_user_func_array('f',[new D]);}
h();
echo "after\n";
