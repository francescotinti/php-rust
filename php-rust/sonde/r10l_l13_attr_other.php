<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
#[Attribute] class Mark{function __construct(public $v=null){}}
#[Mark] function a1($a,$b=2){return "a1:$a:$b";}
#[Mark(1)] function a2(int $a,float|string $b=1.5){return json_encode([$a,$b]);}
#[Mark] function a3(&$a){$a++;return $a;}
#[Mark] function a4(...$r){return json_encode($r);}
#[Mark] function a5($n){return $n<=1?1:$n*a5($n-1);}
#[Mark] function a6(){yield 1;yield 2;return 3;}
#[Mark] function &a7(array &$a){return $a[0];}
#[Mark] function a8(){static $n=0;return ++$n;}
#[Mark] function a9(){return func_get_args();}
#[Mark] function a10($a,$b){return $a.$b;}
#[Mark] function a11(): int {return "5";}
#[Mark] function a12(?Mark $x=null){return 1;}
#[Mark] function a13(int $a=PHP_INT_MAX){return $a;}
#[NonExistent(UNDEF_C)] function a14($a=1){return "a14:$a";}
#[Mark(2)] function a15(){return 15;}
#[Mark('x')] function a16(){return 16;}
#[Mark] #[Mark(3)] function a17(){return 17;}
#[Mark] function a18(#[\SensitiveParameter] $p=1){return 18;}
class AC{ #[Mark] function m($a,$b=2){return "m:$a:$b";} #[Mark] static function s($a=1){return "s:$a";} #[Mark] function __construct(public int|float $v=0){} #[Mark] private function pv(){return "pv";} function cp(){return $this->pv();} #[Mark] function __get($n){return "g:$n";} #[Mark] function __call($n,$a){return "call:$n";} #[Mark] function __toString(){return "str";} #[\ReturnTypeWillChange] function count(){return 3;} #[Mark] function gen(){yield from [1,2];} #[Mark] function th(){throw new RuntimeException("x");} #[Mark] function st(float|string $x){return var_export($x,true);} }
class AD extends AC{ #[\Override] function m($a,$b=3){return "AD".parent::m($a,$b);} }
t(fn()=>[a1(1),a1(1,3),a1(b:5,a:4),a1(...[1,2]),a1(...['b'=>1,'a'=>2])]);
t(fn()=>a1());
t(fn()=>a1(c:1));
t(fn()=>[a2(1),a2(1,2),a2(1,"x")]);
t(fn()=>a2("1"));
t(fn()=>a2(1.5));
t(fn()=>a2(1,[]));
t(fn()=>a2(1,null));
t(function(){$x=1;a3($x);a3($x);return $x;});
t(fn()=>a3(5));
t(fn()=>[a4(),a4(1,2),a4(...[1,2]),a4(x:1,y:2),a4(1,...['k'=>2])]);
t(fn()=>a5(10));
t(function(){$g=a6();return [iterator_to_array($g),$g->getReturn()];});
t(function(){$a=[1,2];$r=&a7($a);$r=9;return $a;});
t(fn()=>[a8(),a8(),a8()]);
t(fn()=>[a9(),a9(1,2,3)]);
t(fn()=>a10(1));
t(fn()=>a10(1,2,3));
t(fn()=>a11());
t(fn()=>a12());
t(fn()=>[a13(),a13(5)]);
t(fn()=>[a14(),a14(2),a15(),a16(),a17(),a18()]);
t(fn()=>[array_map('a1',[1,2]),call_user_func('a1',7),call_user_func_array('a1',['b'=>1,'a'=>0])]);
t(fn()=>array_map('a2',['1','2']));
t(function(){$f=a1(...);$g='a1';return [$f(1),$g(2)];});
t(fn()=>[(new AC)->m(1),(new AC)->m(b:1,a:2),AC::s(),AC::s(5),(new AC)->cp()]);
t(fn()=>[(new AC(5))->v,(new AC(v:6))->v,(new AC)->v]);
t(fn()=>(new AC("5"))->v);
t(fn()=>(new AC(5.5))->v);
t(fn()=>[(new AC)->zz,(new AC)->nope(),(string)new AC,(new AC)->count()]);
t(fn()=>[iterator_to_array((new AC)->gen(),false)]);
t(fn()=>(new AC)->th());
t(fn()=>[(new AC)->st(5),(new AC)->st("5"),(new AC)->st(5.5)]);
t(fn()=>(new AC)->st(true));
t(fn()=>[(new AD)->m(1),(new AD)->m(b:9,a:1)]);
t(fn()=>(new AC)->m());
t(fn()=>[(new ReflectionFunction('a2'))->getAttributes()[0]->getArguments(),(new ReflectionFunction('a1'))->getAttributes()[0]->newInstance()->v,(new ReflectionFunction('a14'))->getAttributes()[0]->getName()]);
t(fn()=>(new ReflectionFunction('a14'))->getAttributes()[0]->getArguments());
t(function(){$t=0;for($i=0;$i<2000;$i++){$t+=a13($i)+strlen(a1($i));}return $t;});
t(function(){$f=#[Mark] fn($a,$b=1)=>$a+$b;$g=#[Mark] function(int $a){return $a;};return [$f(1),$f(...['b'=>2,'a'=>1]),$g(3),array_map($f,[1,2])];});
t(function(){$g=#[Mark] function(int $a){return $a;};return $g("3");});
