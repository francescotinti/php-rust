<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class P{ private $s='priv'; static $st='ST';
 function mk(){return function($a,$b='B'){return $this->s.":$a:$b";};}
 function mkS(){return static function($a,$b='B'){return static::class.":$a:$b:".self::$st;};}
 function mkG(){return function($a,$b='B'){yield $this->s.":$a:$b";};}
 function mkU($u){return function($a,$b='B')use($u){return "$u:$a:$b";};}
 function mkR(&$u){return function($a,$b='B')use(&$u){$u.="+";return "$u:$a:$b";};}
 function mkA(){return fn($a,$b='B')=>$this->s.":$a:$b";}
 function mkV(){return function(...$r){return get_class($this).json_encode($r);};}
 private function pm($a,$b='B'){return "pm:$a:$b";}
 function fcc(){return $this->pm(...);}
 static function sm($a,$b='B'){return static::class.":sm:$a:$b";}
 function fn_args(){return function($a=1,$b=2,$c=3){return [func_num_args(),func_get_args()];};}
}
class P2 extends P{}
t(fn()=>call_user_func_array((new P)->mk(),['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array((new P2)->mkS(),['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array((new P)->mkG(),['b'=>1,'a'=>2])->current());
t(fn()=>call_user_func_array((new P)->mkU('u'),['b'=>1,'a'=>2]));
t(function(){$u='u';$c=(new P)->mkR($u);$r=call_user_func_array($c,['b'=>1,'a'=>2]);$r2=$c(...['a'=>3]);return [$r,$r2,$u];});
t(fn()=>call_user_func_array((new P)->mkA(),['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array((new P2)->mkV(),['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array((new P2)->mkV(),[5,'a'=>2]));
t(fn()=>call_user_func_array((new P)->fcc(),['b'=>1,'a'=>2]));
t(function(){$c=(new P)->fcc();return $c(...['b'=>1,'a'=>2]);});
t(fn()=>call_user_func_array(P2::sm(...),['b'=>1,'a'=>2]));
t(function(){$c=P2::sm(...);return $c(...['a'=>2]);});
t(fn()=>call_user_func_array(Closure::bind((new P)->mk(),new P2,P::class),['a'=>2]));
t(fn()=>call_user_func_array((new P)->mk()->bindTo(new P2),['a'=>2,'b'=>0]));
t(function(){$c=(new P)->mk();return $c->call(new P2,...['b'=>1,'a'=>2]);});
t(function(){$c=(new P)->mk();return $c->__invoke(...['b'=>1,'a'=>2]);});
t(function(){$c=(new P)->mk();return call_user_func_array([$c,'__invoke'],[2,1]);});
t(fn()=>call_user_func_array((new P)->fn_args(),['a'=>7]));
t(fn()=>call_user_func_array((new P)->fn_args(),[7,8]));
t(fn()=>call_user_func_array((new P)->fn_args(),[7,'b'=>8]));
t(fn()=>call_user_func_array((new P)->fn_args(),[7,8,9,10]));
t(function(){$c=function($a,$b=[1,2],$c=PHP_INT_SIZE,$d=P::class,$e=new ArrayObject([1])){return [$a,$b,$c,$d,count($e)];};return call_user_func_array($c,['a'=>0,'e'=>new ArrayObject([1,2])]);});
t(function(){$c=function($a,$b=[1,2],$c=PHP_INT_SIZE,$d=P::class,$e=new ArrayObject([1])){return [$a,$b,$c,$d,count($e)];};return $c(...['a'=>0,'c'=>1]);});
t(function(){$c=function(int $a,?string $b=null,int|float $c=1.5){return [$a,$b,$c];};return call_user_func_array($c,['c'=>'3','a'=>'2']);});
t(function(){$c=function(int $a,?string $b=null,int|float $c=1.5){return [$a,$b,$c];};return call_user_func_array($c,['c'=>'x','a'=>'2']);});
t(function(){$c=function(int $a,?string $b=null,int|float $c=1.5){return [$a,$b,$c];};return call_user_func_array($c,['b'=>5,'a'=>2.0]);});
t(function(){$c=function(int $a,?string $b=null,int|float $c=1.5){return [$a,$b,$c];};return call_user_func_array($c,['b'=>[],'a'=>2]);});
t(function(){$c=function(){return func_get_args();};return call_user_func_array($c,[1,2]);});
t(function(){$c=function($x=0){return func_get_args();};return call_user_func_array($c,['q'=>2]);});
t(function(){$c=function($x=0,...$r){return [func_get_args(),$r];};return call_user_func_array($c,[1,2,'q'=>2]);});
t(function(){$o=new class{ function __invoke($a,$b='B'){return "anon:$a:$b";} };return [call_user_func_array($o,['b'=>1,'a'=>2]),$o(...['a'=>5])];});
t(function(){$o=new class{ function __call($n,$a){return $n.json_encode($a);} static function __callStatic($n,$a){return "S$n".json_encode($a);} };return [call_user_func_array([$o,'x'],['b'=>1,'a'=>2]),call_user_func_array([get_class($o),'y'],['k'=>1,2=>3])];});
t(function(){$o=new class{ function __call($n,$a){return $n.json_encode($a);} };$c=$o->dyn(...);return [call_user_func_array($c,['b'=>1]),$c(...[1,'z'=>2])];});
t(function(){$c=strlen(...);return [call_user_func_array($c,['string'=>'abc']),$c(...['string'=>'ab'])];});
t(function(){$c=str_replace(...);return call_user_func_array($c,['subject'=>'aa','search'=>'a','replace'=>'b']);});
t(function(){$c=array_map(...);return call_user_func_array($c,['array'=>[1],'callback'=>fn($x)=>$x*2]);});
t(function(){$c='array_map';return $c(...['callback'=>fn($x)=>$x*2,'array'=>[1]]);});
t(function(){$c=fn(callable $f,...$a)=>$f(...$a);return $c(fn($a,$b=0)=>"$a$b",...['b'=>1,'a'=>2]);});
function wrapc(callable $f,...$a){return call_user_func_array($f,$a);}
t(fn()=>wrapc('str_pad',string:'x',length:3,pad_string:'-'));
t(function(){$c=fn(...$a)=>$a;return call_user_func_array($c,['x'=>1,'y'=>['z'=>2]]);});
t(fn()=>array_map(fn($a,$b=5)=>"$a$b",['a'=>1,'b'=>2]));
t(function(){$a=['b'=>2,'a'=>1];uasort($a,fn($a,$b)=>$a<=>$b);array_walk($a,function(&$v,$k,$u){$v="$k$u";},'!');return $a;});
t(fn()=>e());

