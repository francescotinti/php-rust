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

t(fn()=>$ao->offsetGet(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$ao->offsetExists(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$cl->__invoke(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$cl->call(new P,...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$cl->bindTo(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>Closure::bind($cl,...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>Closure::fromCallable(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>E::from(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>E::tryFrom(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>E::s(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>E::A->m(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>get_object_vars(new Q(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])));
t(fn()=>(new X(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']))->getMessage());
t(fn()=>(new ArrayObject(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']))->count());
t(fn()=>(new ArrayIterator(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']))->count());
t(fn()=>(new DateTime(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']))->format('Y'));
t(fn()=>DateTime::createFromFormat(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])->format('Y'));
t(fn()=>(new SplFixedArray(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']))->getSize());
t(fn()=>$rf->invoke(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$rf->invokeArgs(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$rm->invoke(null,...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>get_object_vars($rc->newInstance(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])));
t(fn()=>get_object_vars($rc->newInstanceArgs(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])));
t(fn()=>iterator_to_array(gen(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])));
t(fn()=>gen(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])->current());
t(fn()=>$st(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>$st->__invoke(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>(new stdClass(...['k'=>'f'],...['j'=>[1]],...['k'=>'v'])) instanceof stdClass);
t(fn()=>max(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>sprintf(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>array_merge(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>str_replace(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>implode(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>in_array(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>compact(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>call_user_func(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>call_user_func_array(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>array_map(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>usort(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>func_get_args(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>strlen(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>is_callable(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>json_encode(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>var_export(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>intdiv(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>min(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>array_keys(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>range(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>str_repeat(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
t(fn()=>printf(...['k'=>'f'],...['j'=>[1]],...['k'=>'v']));
