<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
function r1(int $a,int &...$r){foreach($r as &$x){$x++;}return j([$a,$r]);}
function r2($a,$b,int &...$r){return j([$a,$b,$r]);}
function r3($a=1,int &...$r){foreach($r as &$x){$x++;}return j([$a,$r]);}
function r4(int $a,string &...$r){return j([$a,$r]);}
function tb($f){$v='5';$w='x';$u=7;try{$o=$f($v,$w,$u);}catch(\Throwable $e){$o=tr($e);}return $o.' | '.j([$v,$w,$u]);}
t(fn()=>tb(fn(&$v,&$w,&$u)=>r1(1,$v)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r1(1,$v,$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r1(1,$u,$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r1(k:$v)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r1(k:$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r2(1,k:$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r2(b:1,k:$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r2(1,2,$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r2(1,2,$v,$u)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r3(k:$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r3(k:$v)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r3(1,$v,$w)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r4(k:$u)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r4(1,$u,$v)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>r4(a:1,k:$u)));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r1',[1,&$v])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r1',['k'=>&$w])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r1',['k'=>&$v])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r2',[1,'k'=>&$w])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r3',['k'=>&$w])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r3',[1,&$v,&$u])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r4',['k'=>&$u])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r1',['a'=>1,'k'=>&$v])));
t(fn()=>tb(fn(&$v,&$w,&$u)=>call_user_func_array('r2',['b'=>1,'k'=>&$w])));

