<?php
function g($a,$b){yield 1;}
set_exception_handler(function($e){echo "[xh:",get_class($e),":",$e->getMessage(),":",$e->getLine(),":",count($e->getTrace()),"]\n";});
$x=g(1);
echo "unreached\n";
