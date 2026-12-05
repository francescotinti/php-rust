<?php
function f($a,$b,$c=1){}
set_exception_handler(function($e){echo "[xh:",get_class($e),":",$e->getMessage(),":",$e->getLine(),":",basename($e->getFile()),":",count($e->getTrace()),"]\n";});
f(c:2,b:2);
