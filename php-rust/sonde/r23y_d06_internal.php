<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function v($a=1,...$r){return [$a,$r];}
function f($a=1,$b=2){return [$a,$b];}
class X extends Exception{} class AO extends ArrayObject{}
class P{function __construct(public $a=1,public $b=2){}} class Q extends P{}
enum E:int{case A=1; static function s($a=1,...$r){return [$a,$r];} function m($a=1,...$r){return [$a,$r];}}
function gen(...$r){$x=yield $r;return $x;}
$ao=new ArrayObject([1,2,3]);$cl=function($a=1,...$r){return [$a,$r];};$st=static fn($a=1,...$r)=>[$a,$r];
$rf=new ReflectionFunction('v');$rm=new ReflectionMethod('E','s');$rc=new ReflectionClass('P');

t(fn()=>$ao->offsetGet(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$ao->offsetExists(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$cl->__invoke(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$cl->call(new P,...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$cl->bindTo(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>Closure::bind($cl,...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>Closure::fromCallable(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>E::from(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>E::tryFrom(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>E::s(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>E::A->m(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>get_object_vars(new Q(...[[3,1,2]],...['k'=>1],...[[5]])));
t(fn()=>(new X(...[[3,1,2]],...['k'=>1],...[[5]]))->getMessage());
t(fn()=>(new ArrayObject(...[[3,1,2]],...['k'=>1],...[[5]]))->count());
t(fn()=>(new ArrayIterator(...[[3,1,2]],...['k'=>1],...[[5]]))->count());
t(fn()=>(new DateTime(...[[3,1,2]],...['k'=>1],...[[5]]))->format('Y'));
t(fn()=>DateTime::createFromFormat(...[[3,1,2]],...['k'=>1],...[[5]])->format('Y'));
t(fn()=>(new SplFixedArray(...[[3,1,2]],...['k'=>1],...[[5]]))->getSize());
t(fn()=>$rf->invoke(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$rf->invokeArgs(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$rm->invoke(null,...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>get_object_vars($rc->newInstance(...[[3,1,2]],...['k'=>1],...[[5]])));
t(fn()=>get_object_vars($rc->newInstanceArgs(...[[3,1,2]],...['k'=>1],...[[5]])));
t(fn()=>iterator_to_array(gen(...[[3,1,2]],...['k'=>1],...[[5]])));
t(fn()=>gen(...[[3,1,2]],...['k'=>1],...[[5]])->current());
t(fn()=>$st(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>$st->__invoke(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>(new stdClass(...[[3,1,2]],...['k'=>1],...[[5]])) instanceof stdClass);
t(fn()=>max(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>sprintf(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>array_merge(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>str_replace(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>implode(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>in_array(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>compact(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>call_user_func(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>call_user_func_array(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>array_map(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>usort(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>func_get_args(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>strlen(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>is_callable(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>json_encode(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>var_export(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>intdiv(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>min(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>array_keys(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>range(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>str_repeat(...[[3,1,2]],...['k'=>1],...[[5]]));
t(fn()=>printf(...[[3,1,2]],...['k'=>1],...[[5]]));
