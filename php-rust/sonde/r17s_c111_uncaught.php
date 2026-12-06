<?php
set_exception_handler(function($e){echo get_class($e),':',$e->getMessage(),'@',$e->getLine(),"\n",str_replace(__DIR__,'',$e->getTraceAsString()),"\n";});
function f($a,$b){}
function k(){return call_user_func_array('f',['b'=>2]);}
k();
