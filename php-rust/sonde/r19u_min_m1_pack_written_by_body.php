<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function v1(...$r){$r['k']=5;return count(debug_backtrace()[0]['args']);}
function v2($a,...$r){$r=['k'=>5];return json_encode(debug_backtrace()[0]['args']);}
function v3(...$o){$o+=['pad'=>0];try{throw new Exception('e');}catch(Exception $e){return json_encode($e->getTrace()[0]['args']);}}
class M{function m(...$r){$r=['s'=>1];return count(debug_backtrace()[0]['args']);}}
t(fn()=>v1());
t(fn()=>v2(1));
t(fn()=>v3());
t(fn()=>(new M)->m());
t(fn()=>call_user_func_array('v1',[]));
