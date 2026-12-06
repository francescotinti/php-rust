<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
$fn='intdiv';$sr='str_repeat';$m=new DateTime('2020-01-01');$ao=new ArrayObject([1]);$ex=new Exception('m');

t(fn()=>intdiv(...['num1'=>1,0]));
t(fn()=>array_fill(...['start_index'=>0,-1,'x']));
t(fn()=>str_repeat(...['string'=>'a',-1]));
t(fn()=>range(...['start'=>1,2,0]));
t(fn()=>array_combine(...['keys'=>[1],[1,2]]));
t(fn()=>array_chunk(...['array'=>[1],0]));
t(fn()=>random_int(...['min'=>5,1]));
t(fn()=>str_pad(...['string'=>'a',5,'']));
t(fn()=>array_rand(...['array'=>[],1]));
t(fn()=>strlen(...['k'=>1,[]]));
t(fn()=>count(...['k'=>1,5]));
t(fn()=>array_sum(...['k'=>1,5]));
t(fn()=>str_contains(...['k'=>1,[],[]]));
t(fn()=>json_decode(...['json'=>'[1]',false,0]));
t(fn()=>$fn(...['num1'=>1,0]));
t(fn()=>call_user_func_array('intdiv',['num1'=>1,0]));
t(fn()=>call_user_func('intdiv',...['num1'=>1,0]));
t(fn()=>array_map('intdiv',...['k'=>[1],[0]]));
t(fn()=>(intdiv(...))(...['num1'=>1,0]));
t(fn()=>$sr(...['string'=>'a',-1]));
t(fn()=>$m->format(...['k'=>1,[]]));
t(fn()=>$ao->offsetGet(...['k'=>1,[]]));
t(fn()=>$ex->getMessage(...['k'=>1,5]));
t(fn()=>(new ArrayObject(...['k'=>1,5]))->count());
t(fn()=>(new Exception(...['k'=>1,[]]))->getMessage());
t(fn()=>(new DateTime(...['k'=>1,'garbage']))->format('Y'));
t(fn()=>new SplFixedArray(...['k'=>1,-5]));
t(fn()=>unserialize(...['k'=>1,[]]));
t(fn()=>ucfirst(...['k'=>1,[]]));
t(fn()=>abs(...['k'=>1,'x']));
