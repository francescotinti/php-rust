<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_scalar($r)||$r===null?var_export($r,true):json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo "\n"; }

set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s]"; return true; });
#[\Deprecated("m1", since: "1.0")] function d1($a=1){ return $a; }
#[\Deprecated] function dgen(){ yield 1; }
#[Attr] function other($a){ return $a; }
class Q { #[\Deprecated("meth")] function m($a){ return $a; } #[\Deprecated] static function s(){ return static::class; } #[\Deprecated("ctor")] function __construct(public $v=0){} }
t(1,fn()=>d1());
t(2,fn()=>d1(a:5));
t(3,fn()=>call_user_func('d1',3));
t(4,fn()=>array_map('d1',[1,2]));
t(5,fn()=>iterator_to_array(dgen()));
t(6,fn()=>other(4));
t(7,fn()=>(new Q(1))->m(2));
t(8,fn()=>Q::s());
t(9,fn()=>d1(...)(7));
t(10,fn()=>(new ReflectionFunction('d1'))->invoke(8));
t(11,fn()=>count((new ReflectionFunction('d1'))->getAttributes()));
t(12,fn()=>@d1(9));
t(13,function(){ set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { return d1(1); } catch(ErrorException $e){ return 'c:'.$e->getMessage(); } finally { restore_error_handler(); } });
t(14,fn()=>d1($und));
t(15,fn()=>d1(d1(2)));
t(16,function(){ $f=[new Q,'m']; return $f(...['a'=>3]); });
t(17,function(){ try { foreach([1,2] as $v){ try { throw new LogicException('x'); } finally { d1($v); } } } catch(LogicException $e){ return 'L'; } });
echo "#18 end\n";
