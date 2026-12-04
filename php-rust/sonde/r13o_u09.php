<?php
set_exception_handler(function($e){echo get_class($e),":",$e->getMessage(),":",$e->getLine(),"\n";});
function f(int $a,$b,int $c=0){}
f(c:"q",a:1);
