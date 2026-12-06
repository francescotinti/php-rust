<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}

function v1(...$r){$r=['k'=>5];return bt();}
function v2($a,...$r){$r['x']=9;return bt();}
function v3(...$r){$r=['k'=>5];throw new Exception('e');}
function v4($a,...$r){$r=['k'=>5,7];throw new Exception('e');}
function v5(...$r){$r[]=3;$r['z']=4;return [func_get_args(),func_num_args(),bt()];}
function v6(...$r){$r='str';return bt();}
function v7(...$r){unset($r);return bt();}
function v8($a,...$r){$r=['q'=>new stdClass];return bt();}
function v9(...$r){$r=['k'=>5];return count(debug_backtrace()[0]['args']);}
function va(...$r){foreach($r as $k=>&$x){$x=$x.'!';}unset($x);$r['n']=1;return bt();}
class K{function m(...$r){$r=['k'=>1];return bt();} static function s($a=1,...$r){$r['k']=2;return bt();} function __construct(...$r){$r=['c'=>3];$this->b=bt();} public $b;}
function g1(...$r){$r=['k'=>5];yield bt();}
t(fn()=>v1());
t(fn()=>v1(1));
t(fn()=>v1(k:1));
t(fn()=>v2(1));
t(fn()=>v2(1,2));
t(fn()=>v2(1,y:2));
t(fn()=>c(fn()=>v3()));
t(fn()=>c(fn()=>v3(1,2)));
t(fn()=>c(fn()=>v3(j:1)));
t(fn()=>c(fn()=>v4(1)));
t(fn()=>c(fn()=>v4(1,2)));
t(fn()=>j(v5()));
t(fn()=>j(v5(1)));
t(fn()=>j(v5(a:1)));
t(fn()=>v6());
t(fn()=>v6(1));
t(fn()=>v6(k:1));
t(fn()=>v7());
t(fn()=>v7(k:1));
t(fn()=>v8(1));
t(fn()=>v9());
t(fn()=>va('a'));
t(fn()=>va(k:'a'));
t(fn()=>va());
t(fn()=>(new K)->m());
t(fn()=>(new K)->m(1));
t(fn()=>K::s());
t(fn()=>K::s(1,2));
t(fn()=>(new K)->b);
t(fn()=>(new K(1))->b);
t(fn()=>call_user_func_array('v1',[]));
t(fn()=>call_user_func_array('v2',[1]));
t(fn()=>call_user_func_array('v2',['a'=>1]));
t(fn()=>g1()->current());
t(fn()=>g1(1)->current());
t(fn()=>array_map('v1',[1])[0]);

