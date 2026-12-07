<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),'@',$e->getLine(),'/',count($e->getTrace()),':',implode(',',array_map(fn($f)=>$f['function'],$e->getTrace())); } echo "\n"; }
function f3($a,$b,$c=3){ return "$a$b$c"; }
function ft(int $a, string $b, ...$r){ return $a.$b.count($r); }
function gs($a,$b){ yield $a; yield $b; }
function gt(int $a,$b=2,...$r){ yield $a+$b; }
function nr($a=1,$b=2){ return func_num_args().":$a$b"; }
function br(&$a,$b){ $a='w'; return $b; }
#[\Deprecated("old")] function dp($a,$b){ return "$a$b"; }
class K { public $l=[];
 function __construct(public $x=0, public $y=0){}
 function m($a,$b,$c=3){ return "$a$b$c"; }
 static function s($a,$b){ return "$a$b"; }
 function gm($a,$b){ yield $a.$b; }
 static function gst($a,$b){ yield $a.$b; }
 function __call($n,$a){ return $n.json_encode($a); }
 static function __callStatic($n,$a){ return $n.json_encode($a); }
 function __invoke($a,$b){ return "i$a$b"; } }
class Q { function __construct(public $a, public $b, public $c=3){} }
abstract class AB { abstract function am($a,$b); static function mk($a,$b){ return new static($a,$b); } function __construct(public $a=0,public $b=0){} }
class AC extends AB { function am($a,$b){ return "$a$b"; } }
class Dt { static $log=''; function __construct(public $n){} function __destruct(){ self::$log.="d{$this->n}"; } }
set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s@$l:",implode(',',array_map(fn($x)=>$x['function'].'('.count($x['args']??[]).')',array_slice(debug_backtrace(),1))),"]"; return true; });
t(1,function(){ return f3(b:2); });
t(2,function(){ return f3(...['b'=>2]); });
t(3,function(){ return call_user_func_array('f3',['b'=>2]); });
t(4,function(){ return ft(b:'x'); });
t(5,function(){ return ft(a:'z',b:'x'); });
t(6,function(){ return iterator_to_array(gs(1)); });
t(7,function(){ return iterator_to_array(gt(b:1)); });
t(8,function(){ return (new K)->m(b:1); });
t(9,function(){ return (new K)->zz(b:1); });
t(10,function(){ $q=new Q(b:1); return 'n'; });
t(11,function(){ $u=5; return br(b:1).$u; });
t(12,function(){ return nr(b:5); });
t(13,function(){ return dp(b:1); });
t(14,function(){ return dp(1); });
t(15,function(){ return f3(b:$undef1); });
t(16,function(){ return ft($undef2, b:'x'); });
