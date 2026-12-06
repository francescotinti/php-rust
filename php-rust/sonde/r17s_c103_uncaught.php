<?php
function g($a,$b){yield 1;}
foreach(call_user_func_array('g',[1]) as $x){}
