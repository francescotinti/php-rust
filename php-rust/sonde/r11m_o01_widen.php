<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class A{} 
function p1(float|string $a){return var_export($a,true);}
function p2(A|float|null $a=null){return var_export($a,true);}
function p3(float|bool $a){return var_export($a,true);}
function p4(float|array $a,float|string ...$r){return var_export($a,true).json_encode(array_map(fn($x)=>var_export($x,true),$r));}
function p5(int|float|string $a){return var_export($a,true);}
function p6(?float $a){return var_export($a,true);}
function p7(float|string &$a){return var_export($a,true);}
function r1($a):float|string{return $a;}
function r2($a):float|A{return $a;}
class W{ public float|string $p='s'; public float|A|null $q=null; public static float|string $s='s'; public float|bool $b=false; public readonly float|string $ro;
 function __construct(public float|string $pp=1.5,float|string $roi=0.5){$this->ro=$roi;}
 function set(float|string $v){$this->p=$v;return var_export($this->p,true);} }
t(fn()=>[p1(5),p1(a:5),p1(...[5]),p1(...['a'=>5]),call_user_func('p1',5),call_user_func_array('p1',[5]),call_user_func_array('p1',['a'=>5])]);
t(fn()=>[p2(5),p2(a:5),p2(...['a'=>5]),call_user_func_array('p2',['a'=>5]),p2()]);
t(fn()=>[p3(5),p3(a:0),call_user_func_array('p3',['a'=>1])]);
t(fn()=>[p4(5,6,7),p4(5,x:6),p4(...[5,6]),call_user_func_array('p4',[5,6,'k'=>7]),call_user_func_array('p4',['a'=>5,'k'=>7])]);
t(fn()=>[p5(5),call_user_func_array('p5',['a'=>5]),p6(5),call_user_func_array('p6',['a'=>5])]);
t(function(){$x=5;$r=p7($x);return [$r,var_export($x,true)];});
t(function(){$x=5;$r=call_user_func_array('p7',[&$x]);return [$r,var_export($x,true)];});
t(function(){$x=5;$r=call_user_func_array('p7',['a'=>&$x]);return [$r,var_export($x,true)];});
t(function(){$x=5;$r=p7(a:$x);return [$r,var_export($x,true)];});
t(function(){$x=5;$r=call_user_func_array('p1',['a'=>&$x]);return [$r,var_export($x,true)];});
t(function(){$x=5;$y=&$x;$r=[p1($x),p1(a:$x),p1(...[$x]),p1(...['a'=>$x])];return [$r,var_export($x,true)];});
t(function(){$a=[5];$y=&$a[0];$r=[p1($a[0]),p1(...$a),call_user_func_array('p1',$a)];return [$r,var_export($a,true)];});
t(fn()=>[var_export(r1(5),true),var_export(r2(5),true)]);
t(function(){$o=new W;$o->p=5;$o->q=6;$o->b=7;W::$s=8;return [var_export($o->p,true),var_export($o->q,true),var_export($o->b,true),var_export(W::$s,true)];});
t(function(){$o=new W(5,6);return [var_export($o->pp,true),var_export($o->ro,true),$o->set(9)];});
t(function(){$o=new W(...['roi'=>6,'pp'=>5]);return [var_export($o->pp,true),var_export($o->ro,true)];});
t(function(){$o=(new ReflectionClass('W'))->newInstance(5,6);return [var_export($o->pp,true),var_export($o->ro,true)];});
t(function(){$o=new W;$n='p';$o->$n=5;$o->{'q'}=6;return [var_export($o->p,true),var_export($o->q,true)];});
t(function(){$o=new W;$r=&$o->p;$r=5;return var_export($o->p,true);});
t(function(){$o=new W;$r=&$o->p;$o->p=5;return var_export($o->p,true);});
t(function(){$o=new W;$o->p=5;$o->p+=1;$o->p++;return var_export($o->p,true);});
t(function(){$o=new W;$o->p=PHP_INT_MAX;return var_export($o->p,true);});
t(function(){$o=new W;[$o->p,$o->q]=[1,2];return [var_export($o->p,true),var_export($o->q,true)];});
t(function(){$o=new W;foreach([3] as $o->p){}return var_export($o->p,true);});
t(function(){$o=new W;$c=clone $o;$c->p=4;return [var_export($o->p,true),var_export($c->p,true)];});
t(function(){$o=unserialize('O:1:"W":2:{s:1:"p";i:5;s:2:"pp";i:6;}');return [var_export($o->p,true),var_export($o->pp,true)];});
t(function(){$f=fn(float|string $a)=>var_export($a,true);return [$f(5),$f(...['a'=>5]),array_map($f,[5]),call_user_func_array($f,['a'=>5])];});
t(function(){$f=function(float|string ...$r){return array_map(fn($x)=>var_export($x,true),$r);};return [$f(1,2),$f(...['k'=>1]),call_user_func_array($f,['k'=>1,'j'=>'s'])];});
t(function(){$o=new class{ function __invoke(float|string $a){return var_export($a,true);} function __call($n,$a){return var_export($a[0]??$a,true);} };return [$o(5),call_user_func_array($o,['a'=>5]),call_user_func_array([$o,'zz'],[5])];});
t(function(){$g=(function(float|string $a){yield var_export($a,true);});return [$g(5)->current(),call_user_func_array($g,['a'=>5])->current()];});
t(fn()=>p1(a:true));
t(fn()=>call_user_func_array('p1',['a'=>null]));
t(fn()=>call_user_func_array('p3',['a'=>'s']));
t(fn()=>call_user_func_array('p2',['a'=>new A])===null);
t(fn()=>e());

