<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
class A{} 
function p1(A|float $x){return var_export($x,true);}
function p2(float|string $x=5){return var_export($x,true);}
function p3(float|string|null $x){return var_export($x,true);}
function p4(float|bool $x){return var_export($x,true);}
function p5(float|array ...$x){return var_export($x[0]??null,true);}
function p6(int|float $x){return var_export($x,true);}
function p7(float|string &$x){return var_export($x,true);}
function p8(?float $x){return var_export($x,true);}
function p9(float|int|string $x){return var_export($x,true);}
function p10(float|Stringable $x){return var_export($x,true);}
function p11(float|iterable $x){return var_export($x,true);}
function p12(float|false $x){return var_export($x,true);}
function p13(float|callable $x){return var_export($x,true);}
function r1($v):float|string{return $v;}
function r2($v):A|float{return $v;}
class W{ public float|string $a='a'; public A|float|null $b=null; public float|string $d=5; static float|string $s='s'; public readonly float|string $ro; public private(set) float|string $asym='x'; public float|string $hk='h'{set{$this->hk=$value;}} public array $arr=[];
 function __construct(public float|string $pp=7,float|string $ro=1){$this->ro=$ro;} function setAsym($v){$this->asym=$v;return $this->asym;} }
class WM{ private float|string $hid='h'; function __set($n,$v){$this->hid=$v;} function get(){return $this->hid;} }
t(fn()=>[p1(5),p2(),p2(6),p3(7),p4(8),p5(9),p6(10),p8(11),p9(12),p10(13),p11(14),p12(15)]);
t(fn()=>p13(16));
t(fn()=>[p1(PHP_INT_MAX),p2(-0),p3(0)]);
t(function(){$x=5;return [p7($x),$x];});
t(fn()=>[r1(5),r2(6)]);
t(fn()=>[call_user_func('p1',5),call_user_func_array('p1',[5]),call_user_func_array('p1',['x'=>5]),array_map('p1',[5])]);
t(function(){$f=p1(...);$g='p1';return [$f(5),$g(5),$f(...['x'=>5]),$g(...[5])];});
t(function(){$x=5;return [call_user_func_array('p1',[&$x]),$x];});
t(function(){$x=5;return [call_user_func_array('p1',['x'=>&$x]),$x];});
t(function(){$x=5;return [call_user_func_array('p7',[&$x]),$x,e()];});
t(function(){$x=5;return [call_user_func_array('p7',['x'=>&$x]),$x,e()];});
t(function(){$o=new W;$o->a=5;$o->b=6;return [var_export($o->a,true),var_export($o->b,true),var_export($o->d,true),var_export($o->pp,true),var_export($o->ro,true)];});
t(function(){$o=new W(8,9);return [var_export($o->pp,true),var_export($o->ro,true)];});
t(function(){$o=new W(pp:8,ro:9);return [var_export($o->pp,true),var_export($o->ro,true)];});
t(function(){$o=new W(...['ro'=>9,'pp'=>8]);return [var_export($o->pp,true),var_export($o->ro,true)];});
t(function(){$o=(new ReflectionClass('W'))->newInstance(8);return var_export($o->pp,true);});
t(function(){W::$s=5;return var_export(W::$s,true);});
t(function(){$o=new W;$r=&$o->a;$r=5;return var_export($o->a,true);});
t(function(){$o=new W;$o->hk=5;return var_export($o->hk,true);});
t(function(){$o=new W;return var_export($o->setAsym(5),true);});
t(function(){$o=new W;$o->a=5;$o->a+=1;$o->a++;return var_export($o->a,true);});
t(function(){$o=new W;$o->a=5;$o->a.='x';return var_export($o->a,true);});
t(function(){$o=new W;$n='a';$o->$n=5;$o->{'b'}=6;return [var_export($o->a,true),var_export($o->b,true)];});
t(function(){$o=new W;[$o->a,$o->b]=[5,6];return [var_export($o->a,true),var_export($o->b,true)];});
t(function(){$o=new W;foreach([5] as $o->a){}return var_export($o->a,true);});
t(function(){$o=new W;$o->a=$o->b=5;return [var_export($o->a,true),var_export($o->b,true)];});
t(function(){$o=new W;$o->a??=5;$o->b??=5;return [var_export($o->a,true),var_export($o->b,true)];});
t(function(){$o=new WM;$o->hid=5;return var_export($o->get(),true);});
t(function(){$o=new W;$c=clone $o;$c->a=5;return [var_export($o->a,true),var_export($c->a,true)];});
t(function(){$o=new W;$o->a=5;$s=serialize($o);$u=unserialize($s);return [var_export($u->a,true),strlen($s)>0];});
t(function(){$o=unserialize('O:1:"W":1:{s:1:"a";i:5;}');return var_export($o->a,true);});
t(function(){$o=new W;$f=function(){$this->a=5;return $this->a;};return var_export($f->call($o),true);});
t(function(){$o=new W;(function() use ($o){$o->a=5;})();array_walk($o->arr,fn()=>1);return var_export($o->a,true);});
t(function(){$o=new W;$rp=new ReflectionProperty('W','a');$rp->setValue($o,5);return var_export($o->a,true);});
t(function(){$o=new W;$o->a=true;return var_export($o->a,true);});
t(function(){$o=new W;$o->b="5";return var_export($o->b,true);});
t(function(){$o=new W;$o->a=null;return var_export($o->a,true);});
t(function(){$o=new W;$o->ro=5;return 1;});
t(function(){$o=new W;$o->asym=5;return 1;});
t(function(){$o=new W;$x=5;$o->a=&$x;return var_export($o->a,true);});
t(function(){$a=['o'=>new W];$a['o']->a=5;return var_export($a['o']->a,true);});
t(function(){$o=new W;$o->arr['k']=new W;$o->arr['k']->a=5;return var_export($o->arr['k']->a,true);});
