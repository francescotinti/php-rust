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

t(fn()=>$ao->offsetGet(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$ao->offsetExists(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$cl->__invoke(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$cl->call(new P,...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$cl->bindTo(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>Closure::bind($cl,...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>Closure::fromCallable(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>E::from(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>E::tryFrom(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>E::s(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>E::A->m(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>get_object_vars(new Q(...['k'=>1,5],...['j'=>2],...[7])));
t(fn()=>(new X(...['k'=>1,5],...['j'=>2],...[7]))->getMessage());
t(fn()=>(new ArrayObject(...['k'=>1,5],...['j'=>2],...[7]))->count());
t(fn()=>(new ArrayIterator(...['k'=>1,5],...['j'=>2],...[7]))->count());
t(fn()=>(new DateTime(...['k'=>1,5],...['j'=>2],...[7]))->format('Y'));
t(fn()=>DateTime::createFromFormat(...['k'=>1,5],...['j'=>2],...[7])->format('Y'));
t(fn()=>(new SplFixedArray(...['k'=>1,5],...['j'=>2],...[7]))->getSize());
t(fn()=>$rf->invoke(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$rf->invokeArgs(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$rm->invoke(null,...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>get_object_vars($rc->newInstance(...['k'=>1,5],...['j'=>2],...[7])));
t(fn()=>get_object_vars($rc->newInstanceArgs(...['k'=>1,5],...['j'=>2],...[7])));
t(fn()=>iterator_to_array(gen(...['k'=>1,5],...['j'=>2],...[7])));
t(fn()=>gen(...['k'=>1,5],...['j'=>2],...[7])->current());
t(fn()=>$st(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>$st->__invoke(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>(new stdClass(...['k'=>1,5],...['j'=>2],...[7])) instanceof stdClass);
t(fn()=>max(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>sprintf(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>array_merge(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>str_replace(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>implode(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>in_array(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>compact(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>call_user_func(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>call_user_func_array(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>array_map(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>usort(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>func_get_args(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>strlen(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>is_callable(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>json_encode(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>var_export(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>intdiv(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>min(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>array_keys(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>range(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>str_repeat(...['k'=>1,5],...['j'=>2],...[7]));
t(fn()=>printf(...['k'=>1,5],...['j'=>2],...[7]));
