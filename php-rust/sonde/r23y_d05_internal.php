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

t(fn()=>$ao->offsetGet(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$ao->offsetExists(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$cl->__invoke(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$cl->call(new P,...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$cl->bindTo(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>Closure::bind($cl,...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>Closure::fromCallable(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>E::from(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>E::tryFrom(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>E::s(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>E::A->m(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>get_object_vars(new Q(...['a'=>'x'],...['b'=>'y'],...[4])));
t(fn()=>(new X(...['a'=>'x'],...['b'=>'y'],...[4]))->getMessage());
t(fn()=>(new ArrayObject(...['a'=>'x'],...['b'=>'y'],...[4]))->count());
t(fn()=>(new ArrayIterator(...['a'=>'x'],...['b'=>'y'],...[4]))->count());
t(fn()=>(new DateTime(...['a'=>'x'],...['b'=>'y'],...[4]))->format('Y'));
t(fn()=>DateTime::createFromFormat(...['a'=>'x'],...['b'=>'y'],...[4])->format('Y'));
t(fn()=>(new SplFixedArray(...['a'=>'x'],...['b'=>'y'],...[4]))->getSize());
t(fn()=>$rf->invoke(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$rf->invokeArgs(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$rm->invoke(null,...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>get_object_vars($rc->newInstance(...['a'=>'x'],...['b'=>'y'],...[4])));
t(fn()=>get_object_vars($rc->newInstanceArgs(...['a'=>'x'],...['b'=>'y'],...[4])));
t(fn()=>iterator_to_array(gen(...['a'=>'x'],...['b'=>'y'],...[4])));
t(fn()=>gen(...['a'=>'x'],...['b'=>'y'],...[4])->current());
t(fn()=>$st(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>$st->__invoke(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>(new stdClass(...['a'=>'x'],...['b'=>'y'],...[4])) instanceof stdClass);
t(fn()=>max(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>sprintf(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>array_merge(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>str_replace(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>implode(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>in_array(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>compact(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>call_user_func(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>call_user_func_array(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>array_map(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>usort(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>func_get_args(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>strlen(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>is_callable(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>json_encode(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>var_export(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>intdiv(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>min(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>array_keys(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>range(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>str_repeat(...['a'=>'x'],...['b'=>'y'],...[4]));
t(fn()=>printf(...['a'=>'x'],...['b'=>'y'],...[4]));
