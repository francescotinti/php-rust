<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(float $a,$b='d',?int ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}
class C1{function m(mixed $a){snap(func_num_args(),func_get_args());$fw=u(f0(1,p:2));if(true)throw new Exception('b1');return [$a,$fw];}}
class C2{public $v;function __construct(int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})('f0'));$this->v=[$r,$fw];}}
class C3{public $v;function __construct(?int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array([new C1,'m'],$r));$this->v=[$r,$fw];}}
function f4(?int $a,int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})('f0'));return [$a,$r,$fw];}
class C5{static function m(mixed $a,...$r){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(...$r,...['p'=>2]));return [$a,$r,$fw];}}
class C6{public $v;function __construct(){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(q:1));$this->v=[$fw];}}
class C7{public $v;function __construct(array ...$r){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(...$r));$this->v=[$r,$fw];}}
class C8{public $v;function __construct($a,int|string $b,int ...$r){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(...['p'=>2],...$r));if(count(func_get_args())%2)throw new Exception('b8');$this->v=[$a,$b,$r,$fw];}}
t(function(){$v0='1.5';$r=call_user_func_array(f4(...),[$v0]);return $r;});
t(function(){$v0=1;$w1='5';$r=C5::m(...[&$v0,'x'=>new ArrayObject([1]),'z'=>&$w1]);return $r;});
t(function(){$v0=0;$r=(new C6($v0))->v;return $r;});
t(function(){$w0=[1];$w1=1;$w2=3.0;$r=(new C8(y:$w0,z:$w1,x:$w2))->v;return $r;});
t(function(){$w0=2.5;$r=(new C6(z:$w0))->v;return $r;});
t(function(){$v0='1.5';$w0='1.5';$w1=7;$w2='1.5';$r=(new C6($v0,k:$w0,x:$w1,y:$w2))->v;return $r;});
t(function(){$r=(new C3(k:new ArrayObject([1])))->v;return $r;});
t(function(){$w0=7;$w1=[1];$w2='5';$r=(new C6(k:$w0,x:$w1,y:$w2))->v;return $r;});
t(function(){$w0=[1];$w1=2.5;$r=call_user_func_array(f4(...),['a'=>&$w0,'x'=>&$w1]);return $r;});
t(function(){$v0=0;$r=(new C2(...[$v0]))->v;return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$v0=[1];$v1='1.5';$r=call_user_func_array(f4(...),[$v0,$v1]);return $r;});
t(function(){$v0=null;$v1=true;$w0='5 apples';$r=(new C8($v0,$v1,a:$w0))->v;return $r;});
t(function(){$v0=7;$v1=null;$w0=1;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'y'=>$w0]);})(f4(...));return $r;});
t(function(){$v0=[1];$r=f4($v0);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v0=0;$r=(new C8($v0))->v;return $r;});
t(function(){$v0='1.5';$v1=3.0;$r=(new C8(...[&$v0,&$v1],...[]))->v;return $r;});
t(function(){$r=call_user_func_array(f4(...),[]);return $r;});
t(function(){$w0=7;$r=(new C7(y:$w0))->v;return $r;});
t(function(){$w0=1;$w1=3.0;$r=(new C3(k:$w0,x:$w1))->v;return $r;});
t(function(){$w0=1;$w1=true;$r=C5::m(...['a'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0=null;$w1='1.5';$r=(new C6(y:$w0,z:$w1))->v;return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(new C8())->v;return $r;});
t(function(){$v0=null;$w0=7;$w1='5 apples';$r=(new C7($v0,x:$w0,y:$w1))->v;return $r;});
t(function(){$v0=0;$w0='x';$r=(new C6($v0,k:$w0,x:new ArrayObject([1])))->v;return $r;});
t(function(){$w0=[1];$w1=true;$w2=7;$r=(new C2(y:$w0,z:$w1,k:$w2))->v;return $r;});
t(function(){$w0='1.5';$w1=[1];$r=(new C7(...['z'=>$w0,'k'=>$w1]))->v;return $r;});
t(function(){$w0='x';$r=(new C6(new ArrayObject([1]),x:$w0))->v;return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$v0=true;$w0=0;$r=call_user_func_array('C5::m',[&$v0,'a'=>&$w0]);return $r;});
t(function(){$r=(new C2())->v;return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$w0=3.0;$r=(new C6(x:$w0))->v;return $r;});
t(function(){$w0=null;$r=C5::m(...[new ArrayObject([1])],...['x'=>$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=[1];$w0=3.0;$r=f4($v0,k:$w0);return $r;});
t(function(){$v0=true;$v1=1;$w0=1;$w1='5';$w2=0;$w3='x';$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,$v1],...['k'=>$w0,'z'=>$w1,'x'=>$w2,'a'=>$w3]);})('C5::m');return $r;});
