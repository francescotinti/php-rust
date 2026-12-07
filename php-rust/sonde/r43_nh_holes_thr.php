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
set_error_handler(function($no,$s,$f,$l){ throw new ErrorException($s,0,$no,$f,$l); });
t(1,function(){ return f3(b:2); });
t(2,function(){ return f3(c:1,a:2); });
t(3,function(){ return f3(1); });
t(4,function(){ return f3(...['b'=>2]); });
t(5,function(){ return call_user_func_array('f3',['b'=>2]); });
t(6,function(){ $f='f3'; return $f(...['c'=>1]); });
t(7,function(){ return ft(b:'x'); });
t(8,function(){ return ft(b:[]); });
t(9,function(){ return ft(a:'z',b:'x'); });
t(10,function(){ return call_user_func_array('ft',['b'=>[] ]); });
t(11,function(){ return ft(...['b'=>'x','z'=>1]); });
t(12,function(){ return iterator_to_array(gs(1)); });
t(13,function(){ $g=gs(b:1); return 'made'; });
t(14,function(){ $g=gs(1); return 'made'; });
t(15,function(){ foreach(gs(1) as $x){} return 'x'; });
t(16,function(){ return iterator_to_array(gt()); });
t(17,function(){ return iterator_to_array(gt(b:1)); });
t(18,function(){ return iterator_to_array(gt('z',b:1)); });
t(19,function(){ return iterator_to_array((new K)->gm(1)); });
t(20,function(){ return iterator_to_array(K::gst(b:1)); });
t(21,function(){ $f=fn($a,$b)=>yield $a; return iterator_to_array($f(1)); });
t(22,function(){ $f=function($a,$b){ yield $a; }; return iterator_to_array($f(...['b'=>1])); });
t(23,function(){ return (new K)->m(b:1); });
t(24,function(){ return (new K)->m(c:1,a:2); });
t(25,function(){ return K::s(b:1); });
t(26,function(){ return (new K)->zz(b:1); });
t(27,function(){ return K::zz(b:1,a:2); });
t(28,function(){ $o=new K; return $o(...['b'=>1]); });
t(29,function(){ return call_user_func_array(new K,['b'=>1]); });
t(30,function(){ $q=new Q(b:1); return 'n'; });
t(31,function(){ $q=new Q(c:1,a:2); return 'n'; });
t(32,function(){ $q=new Q(...['b'=>1]); return 'n'; });
t(33,function(){ return get_object_vars(AC::mk(b:1)); });
t(34,function(){ return (new AC)->am(b:1); });
t(35,function(){ $u=5; return br(b:1).$u; });
t(36,function(){ $f=f3(...); return $f(...['b'=>1]); });
t(37,function(){ $f=(new K)->m(...); return $f(...['c'=>1]); });
t(38,function(){ $f=K::s(...); return $f(...['b'=>1]); });
t(39,function(){ return nr(b:5); });
t(40,function(){ return nr(...['b'=>5]); });
t(41,function(){ return dp(b:1); });
t(42,function(){ return dp(1); });
t(43,function(){ return array_map('f3',[1],[2]).''; });
t(44,function(){ return array_map(fn($x)=>iterator_to_array(gs($x)),[1]); });
t(45,function(){ try { return f3(b:new Dt(1)); } finally { echo Dt::$log; Dt::$log=''; } });
t(46,function(){ try { return iterator_to_array(gs(new Dt(2))); } finally { echo Dt::$log; Dt::$log=''; } });
t(47,function(){ return f3(b:$undef1); });
t(48,function(){ return ft($undef2, b:'x'); });
t(49,function(){ $f=static fn($a,$b)=>$a.$b; return $f(...['b'=>1]); });
t(50,function(){ $c=Closure::bind(function($a,$b){ return $this->x.$a.$b; }, new K(7), K::class); return $c(...['b'=>1]); });
