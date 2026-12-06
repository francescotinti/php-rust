<?php
set_error_handler(function($n,$s,$f,$l){throw new ErrorException("Warning: $s",0,$n,$f,$l);});
function f($a,$b){return [$a,$b];}
function summ($e){$args=$e->getTrace()[0]['args']??[];$s=0;foreach($args as $v){$s+=(int)$v;}return "sum=$s n=".count($args);}
function probe($n,$f){echo "#$n ";try{try{$f();echo "no error\n";}catch(Error $e){echo summ($e),"\n";}}catch(ErrorException $x){echo get_class($x),': ',$x->getMessage(),"\n";}}
probe(1,fn()=>f(b:1));
probe(2,fn()=>call_user_func_array('f',['b'=>1]));
