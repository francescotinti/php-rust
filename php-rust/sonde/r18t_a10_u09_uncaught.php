<?php
function f($a,$b,$c=1){}
function k(){call_user_func_array('f',['c'=>1,'a'=>new stdClass]);}
k();
