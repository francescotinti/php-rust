<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

#[\Attribute(\Attribute::TARGET_ALL)] class Meta{ function __construct(public $v=null){ $GLOBALS['E'][]='META-CTOR'; } }
#[\Attribute] class Deprecated2{}
#[Meta(1)] function rec($n){return $n<=0?0:1+rec($n-1);}
#[Meta] function sum(int ...$n){return array_sum($n);}
#[Meta] function &refret(array &$a){return $a['k'];}
#[Meta] function byref(&$a,$b=2){$a+=$b;return $a;}
#[Meta] function gen($n){for($i=0;$i<$n;$i++){$x=yield $i;if($x)return $x;}return 'end';}
#[Meta] function stat9(){static $c=0;return ++$c;}
#[Meta] function typed(int $a,?string $b=null,float $c=1):string{return "$a|$b|$c";}
#[Meta] function defs($a,$b=PHP_INT_SIZE,$c=[1,2],$d=null){return [$a,$b,$c,$d];}
#[Meta] function nd(){return 5;}
#[\NoDiscard] function mustuse(){return 5;}
#[Meta(3)] function rtw(){return 6;}
#[Deprecated2] function d2(){return 'd2';}
function sp(#[\SensitiveParameter] $secret,$b=1){return strlen($secret)+$b;}
function pa(#[Meta] $x,#[Meta(2)] &$y){$y=$x;return $x;}
#[Meta] function fga(){return [func_num_args(),func_get_args()];}
#[Meta] function thrower($a){throw new RuntimeException("t$a");}
#[Meta] function closureMaker($a){return fn($b)=>$a+$b;}
class AT{ public $p=1;
 #[Meta] function m($a,$b=2){return $this->p+$a+$b;}
 #[Meta] static function s($a=1){return static::class.$a;}
 #[Meta] function __construct($p=1){$this->p=$p;}
 #[Meta] function __get($n){return "g$n";}
 #[Meta] function __call($n,$a){return $n.count($a);}
 #[Meta] function __invoke($a){return "inv$a";}
 #[Meta] function __toString(){return "str";}
 #[Meta] function ov(){return 'ov';}
 #[Meta] function gen(){yield from [1,2];return 3;}
 #[Meta] function fluent(){return $this;}
 #[Meta] private function pv(){return 'pv';} function cpv(){return $this->pv();}
 #[Meta] function thisret(){return fn()=>$this->p;}
 #[Meta] function __destruct(){$GLOBALS['E'][]='~';}
}
class AT2 extends AT{ #[\Override] function ov(){return 'ov2'.parent::ov();} function m($a,$b=2){return parent::m($a,$b)*10;} }
t(fn()=>[rec(50),rec(5000)]);
t(fn()=>[sum(1,2,3),sum(...[4,5]),sum(),call_user_func_array('sum',[1,'k'=>2])]);
t(function(){$a=['k'=>1];$r=&refret($a);$r=7;return $a;});
t(function(){$x=1;$r=[byref($x),byref($x,5),byref(b:1,a:$x),$x];$y=['z'=>1];byref($y['z']);byref($y['new']);return [$r,$y,e()];});
t(function(){$g=gen(3);$r=[];foreach($g as $v)$r[]=$v;$g2=gen(3);$g2->current();$g2->send('S');return [$r,$g->getReturn(),$g2->getReturn()];});
t(fn()=>[stat9(),stat9(),stat9()]);
t(fn()=>[typed(1),typed('2','b',3),typed(c:2,a:1)]);
t(fn()=>typed('x'));
t(fn()=>typed(1.5));
t(fn()=>[defs(1),defs(1,d:4),defs(...['a'=>0,'c'=>3])]);
t(function(){nd();mustuse();$x=mustuse();return [$x,rtw(),d2(),e()];});
t(fn()=>[sp('abc'),sp(b:2,secret:'x')]);
t(function(){$y=0;return [pa(4,$y),$y];});
t(fn()=>[fga(),fga(1,2),call_user_func('fga',3),call_user_func_array('fga',[4,5,6])]);
t(fn()=>thrower(1));
t(function(){try{thrower(2);}catch(RuntimeException $e){return [$e->getMessage(),$e->getLine(),$e->getTrace()[0]['function'],count($e->getTrace())];}});
t(fn()=>[closureMaker(1)(2),array_map(closureMaker(10),[1,2])]);
t(function(){$o=new AT(5);return [$o->m(1),$o->m(b:0,a:0),AT::s(),AT2::s(2),$o->undefined,$o->dyn(1,2),$o(3),"$o",$o->ov(),$o->cpv(),$o->fluent()->fluent()->p,$o->thisret()()];});
t(function(){$o=new AT2(5);return [$o->m(1),$o->ov(),iterator_to_array($o->gen(),false),call_user_func_array([$o,'m'],['b'=>1,'a'=>1]),e()];});
t(function(){$o=new AT(2);$f=$o->m(...);$g=AT::s(...);$h=[$o,'m'];return [$f(1),$g(),$h(1,1),array_map([$o,'m'],[1,2]),e()];});
t(function(){$r=new ReflectionFunction('rec');$a=$r->getAttributes();return [count($a),$a[0]->getName(),$a[0]->getArguments(),e(),$a[0]->newInstance()->v,e()];});
t(function(){$r=new ReflectionMethod('AT','m');$a=$r->getAttributes();return [count($a),$a[0]->getName(),$r->invoke(new AT(1),1),(new ReflectionFunction('d2'))->getAttributes()[0]->getName(),(new ReflectionFunction('d2'))->isDeprecated()];});
t(function(){$r=new ReflectionFunction('pa');$p=$r->getParameters();return [count($p[0]->getAttributes()),$p[1]->getAttributes()[0]->getArguments(),$p[1]->isPassedByReference()];});
t(function(){$a=[3,1,2];usort($a,#[Meta] fn($x,$y)=>$x<=>$y);$f=#[Meta] function($x) use($a){return $x+count($a);};$s=#[Meta] static fn($x)=>$x*2;return [$a,$f(1),$s(2),array_map($f,[1]),(new ReflectionFunction($f))->getAttributes()[0]->getName()];});
t(function(){$t=microtime(true);$s=0;for($i=0;$i<200000;$i++){$s+=stat9();}return $s>0;});
t(function(){function_exists('rec');return [is_callable('rec'),(new ReflectionFunction('typed'))->getNumberOfParameters(),(string)(new ReflectionFunction('typed'))->getReturnType()];});
t(function(){$f=new Fiber(#[Meta] function($a){$b=Fiber::suspend($a+1);return $b+rec(3);});$x=$f->start(1);$f->resume(10);return [$x,$f->getReturn()];});
t(function(){try{rec();}catch(ArgumentCountError $e){return preg_replace('/ passed in .* on line \d+/','',$e->getMessage());}});
t(function(){try{typed(b:'x');}catch(ArgumentCountError $e){return preg_replace('/ passed in .* on line \d+/','',$e->getMessage());}});
t(function(){try{(new AT)->m();}catch(ArgumentCountError $e){return preg_replace('/ passed in .* on line \d+/','',$e->getMessage());}});
t(function(){try{rec(1,2,x:3);}catch(Error $e){return $e->getMessage();}});
t(fn()=>e());

