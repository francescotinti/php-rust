<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):(($r instanceof Closure)?'closure':get_class($r))),"\n"; }
set_error_handler(function($n,$s,$f,$l){ echo '[',$n,':',substr($s,0,40),']'; return true; });

function f($a,$b=2,...$r){ return func_get_args(); }
function br(&$a,$b=1){ $a.='!'; return $a.$b; }
function ty(int $a, ?string $b=null, int|float ...$r){ return [$a,$b,$r]; }
#[\Deprecated('use g','8.1')] function dp($a,$b=1){ return $a+$b; }
class C { function __construct(public $x=0,public $y=0){} function m($a,$b=5){ return [$a,$b,static::class]; } static function s($a,$b=5){ return [$a,$b,static::class]; } function __call($n,$a){ return [$n,$a]; } static function __callStatic($n,$a){ return [$n,$a]; } function __invoke($p,$q=9){ return [$p,$q]; } #[\Deprecated] function old($v=1){ return $v; } private function pv($z){ return $z; } function viaPv(){ return call_user_func_array([$this,'pv'],['z'=>7]); } }
class E2 extends C {}
enum Z: int { case A=1; case B=2; static function mk(int $v, $d='x'){ return self::from($v)->name.$d; } }
t(1,fn()=>call_user_func_array('f',['b'=>1,'a'=>2]));
t(2,fn()=>call_user_func_array('f',[1,2,3,'k'=>4]));
t(3,fn()=>call_user_func_array('f',['b'=>1]));
t(4,fn()=>call_user_func_array('f',['a'=>1,'zz'=>2,'yy'=>3]));
t(5,function(){ $v='x'; $r=call_user_func_array('br',[&$v,'b'=>2]); return $r.$v; });
t(6,function(){ $v='x'; $r=call_user_func_array('br',['a'=>$v]); return $r.$v; });
t(7,fn()=>call_user_func_array('ty',['b'=>'s','a'=>'5']));
t(8,fn()=>call_user_func_array('ty',[1,'x',2,'3.5','q'=>4]));
t(9,fn()=>call_user_func_array('ty',[1,'x','bad']));
t(10,fn()=>call_user_func_array([new C,'m'],['b'=>1,'a'=>2]));
t(11,fn()=>call_user_func_array(['E2','s'],['b'=>1,'a'=>2]));
t(12,fn()=>call_user_func_array([new C,'nope'],['b'=>1,'a'=>2]));
t(13,fn()=>call_user_func_array('C::nope',['b'=>1,3]));
t(14,fn()=>call_user_func_array(new C,['q'=>1,'p'=>2]));
t(15,fn()=>(new C)->viaPv());
t(16,fn()=>call_user_func_array([new C,'pv'],['z'=>7]));
t(17,fn()=>call_user_func_array('Z::mk',['d'=>'!','v'=>2]));
t(18,fn()=>call_user_func_array([Z::class,'from'],['value'=>1])->name);
t(19,fn()=>Z::from(...['value'=>2])->name);
t(20,fn()=>Z::tryFrom(...['value'=>9]));
t(21,fn()=>dp(1));
t(22,fn()=>call_user_func_array('dp',['b'=>5,'a'=>1]));
t(23,fn()=>array_map('dp',[1,2]));
t(24,fn()=>(new C)->old());
t(25,fn()=>call_user_func([new C,'old'],3));
t(26,function(){ $c=dp(...); return $c(2,3); });
t(27,function(){ $a=['b'=>1,'a'=>2]; $f='f'; return $f(...$a); });
t(28,function(){ $a=['a'=>2]; $b=[7,8]; return f(...$a,...$b); });
t(29,function(){ $o=new C; $m='m'; return $o->$m(...['b'=>3,'a'=>4]); });
t(30,fn()=>new C(...['y'=>1,'x'=>2]));
t(31,fn()=>(new ReflectionClass('C'))->newInstanceArgs(['y'=>5])->y);
t(32,fn()=>str_pad(string:'a', length:3, pad_string:'-', pad_type:STR_PAD_LEFT));
t(33,fn()=>call_user_func_array('str_pad',['string'=>'a','length'=>3,'pad_string'=>'*']));
t(34,fn()=>array_slice(array:[1,2,3], offset:1, preserve_keys:true));
t(35,fn()=>in_array(needle:'1', haystack:[1], strict:true));
t(36,fn()=>f(...new ArrayIterator(['a'=>1,'b'=>2,'c'=>3])));
t(37,fn()=>f(...(function(){ yield 'b'=>1; yield 'a'=>2; })()));
echo "#39 end\n";
