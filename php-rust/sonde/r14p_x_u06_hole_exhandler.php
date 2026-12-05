<?php
function f($a,$b,$c=1){}
set_exception_handler(function($e){echo "[xh:",get_class($e),":",$e->getLine(),"]";f(c:1,a:1);});
f(c:2,b:2);
