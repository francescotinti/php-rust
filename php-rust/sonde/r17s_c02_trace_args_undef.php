<?php
set_error_handler(function($n,$s,$f,$l){throw new ErrorException("Warning: $s",0,$n,$f,$l);});
function f($a,$b){return [$a,$b];}
function g($a,$b,$c=3){return 1;}
class M{function m($a,$b){} static function s($a,$b){} function __construct($a=0,$b=0){} function __invoke($a,$b){}}
class N{function __construct($a,$b){}}
function summ($e){$args=$e->getTrace()[0]['args']??[];$s=0;foreach($args as $v){$s+=(int)$v;}return "sum=$s n=".count($args);}
function probe($n,$f){echo "#$n ";try{try{$f();echo "no error\n";}catch(Error $e){echo summ($e),"\n";}}catch(ErrorException $x){echo get_class($x),': ',$x->getMessage(),"\n";}}
probe(1,fn()=>call_user_func_array('f',['b'=>1]));
probe(2,function(){$c='f';return $c(...['b'=>1]);});
probe(3,fn()=>f(b:1));
probe(4,fn()=>call_user_func_array('g',['c'=>5,'b'=>1]));
probe(5,fn()=>call_user_func_array([new M,'m'],['b'=>1]));
probe(6,fn()=>call_user_func_array('M::s',['b'=>1]));
probe(7,fn()=>(new M)->m(b:1));
probe(8,fn()=>call_user_func_array(fn($a,$b)=>1,['b'=>1]));
probe(9,fn()=>M::s(b:1));
probe(10,fn()=>new N(b:1));
probe(11,fn()=>call_user_func_array(new M,['b'=>1]));
probe(12,fn()=>f(...['b'=>1]));
probe(13,function(){try{f(b:1);}catch(Error $e){echo json_encode(array_map(fn($v)=>$v,$e->getTrace()[0]['args']??[])),"\n";}});
probe(14,function(){try{f(b:1);}catch(Error $e){$a=$e->getTrace()[0]['args']??[null];[$p]=$a;echo var_export($p,true),"\n";}});
probe(15,function(){try{g(c:1);}catch(Error $e){echo implode(',',array_map('strval',$e->getTrace()[0]['args']??[])),"\n";}});
probe(16,function(){try{f(b:1);}catch(Error $e){echo str_replace(__DIR__,'',$e->getTraceAsString()),"\n";}});
