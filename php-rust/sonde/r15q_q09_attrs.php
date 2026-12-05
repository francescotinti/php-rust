<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

#[Attribute] class MyA{function __construct(public $x=1){}}
#[MyA] function a1(int $a,float $b=1,...$r){return [$a,$b,$r];}
#[MyA(x:5)] function a2(&$a,$b=2){$a.="!";return func_get_args();}
function a3(#[\SensitiveParameter] $a){return $a;}
#[MyA] function a4(int|string $a,?float $b=null){static $n=0;$n++;return [$a,$b,$n];}
#[MyA] function a5($n){return $n<=0?0:$n+a5($n-1);}
#[MyA] function a6(){yield 1;yield 2;return 3;}
#[MyA] function &a7(array &$arr){return $arr[0];}
#[\NoDiscard] function a8($a){return $a;}
#[MyA] function a9(string ...$s){return $s;}
#[MyA] function a10(float|string $a){return $a;}
#[\Deprecated("old",since:"1.0")] function d1($a,$b=2){return [$a,$b];}
#[\Deprecated] function d2(int $a,&$b,$c){return 1;}
#[\Deprecated] function d3(){yield 1;}
class CA{ #[MyA] function m(int $a,$b=2){return [$a,$b,func_num_args()];} #[MyA] static function s(float $a){return $a;} #[MyA] function __construct(public int $p=0){} #[MyA] function __invoke($a){return $a;}
 #[\Override] function __toString(){return "ca";} #[\Deprecated("m old")] function dm($a,$b){return [$a,$b];} #[\Deprecated] static function ds($a){return $a;}
 #[\ReturnTypeWillChange] function r(){return 1;} #[MyA] private function pv($a){return $a;} function callpv(){return $this->pv(a:5);} #[MyA] function __call($n,$a){return [$n,$a];}}
function eh(callable $f){$e=[];set_error_handler(function($n,$s)use(&$e){$e[]="$n:$s";return true;});try{$r=$f();}catch(Throwable $x){$r=get_class($x).":".$x->getMessage();}finally{restore_error_handler();}return [$r,$e];}
t(fn()=>a1("5","2"));
t(fn()=>a1(a:"5",z:1));
t(fn()=>a1("x"));
t(fn()=>a1(1.5));
t(fn()=>eh(fn()=>a1(1.5)));
t(function(){$x="q";return [a2($x),$x];});
t(function(){$x="q";return [a2(b:1,a:$x),$x];});
t(function(){$x="q";return [call_user_func_array('a2',[&$x]),$x];});
t(fn()=>eh(function(){$x="q";return [call_user_func_array('a2',[$x]),$x];}));
t(function(){$x="q";return [array_map('a3',[1,2]),a3(a:7)];});
t(fn()=>[a4(1),a4("x",2),a4(a:3,b:"4")]);
t(fn()=>a4([]));
t(fn()=>a5(50));
t(function(){$g=a6();$o=[];foreach($g as $v)$o[]=$v;return [$o,$g->getReturn()];});
t(function(){$a=[1,2];$r=&a7($a);$r=9;return $a;});
t(fn()=>eh(function(){a8(1);return 1;}));
t(fn()=>a9("a",5,"c"));
t(fn()=>a9(...['x'=>1,'y'=>"z"]));
t(fn()=>a9([]));
t(fn()=>a10(5));
t(fn()=>[(new CA)->m("5"),(new CA)->m(b:1,a:2),CA::s(5),CA::s(a:"5.5")]);
t(fn()=>(new CA)->m(b:1));
t(fn()=>(new CA(p:"7"))->p);
t(fn()=>new CA(p:"x"));
t(fn()=>[(new CA)(3),array_map(new CA,[1,2]),(string)new CA,(new CA)->r(),(new CA)->callpv(),(new CA)->zz(1,2)]);
t(fn()=>call_user_func_array([new CA,'m'],['b'=>1,'a'=>'9']));
t(fn()=>call_user_func_array([new CA,'m'],['b'=>1]));
t(fn()=>eh(fn()=>d1(1)));
t(fn()=>eh(fn()=>d1(b:1)));
t(fn()=>eh(fn()=>d1(b:1,a:2)));
t(fn()=>eh(fn()=>call_user_func_array('d1',['b'=>1])));
t(fn()=>eh(fn()=>call_user_func_array('d1',['b'=>1,'a'=>0])));
t(fn()=>eh(function(){$x=1;return d2("z",$x,3);}));
t(fn()=>eh(function(){$x=1;return d2(c:3,b:$x);}));
t(fn()=>eh(function(){return call_user_func_array('d2',['a'=>1,'b'=>2]);}));
t(fn()=>eh(function(){return call_user_func_array('d2',['c'=>1,'b'=>2]);}));
t(fn()=>eh(function(){return iterator_to_array(d3());}));
t(fn()=>eh(fn()=>(new CA)->dm(b:1)));
t(fn()=>eh(fn()=>(new CA)->dm(b:1,a:2)));
t(fn()=>eh(fn()=>CA::ds(...['a'=>1])));
t(fn()=>eh(fn()=>array_map('CA::ds',[1,2])));
t(fn()=>eh(function(){$f=d1(...);return $f(...['b'=>5]);}));
t(fn()=>array_map(fn($a)=>$a->getName(),(new ReflectionFunction('a2'))->getAttributes()));
t(fn()=>(new ReflectionFunction('a2'))->getAttributes()[0]->newInstance()->x);
t(fn()=>(new ReflectionFunction('d1'))->getAttributes()[0]->getArguments());
