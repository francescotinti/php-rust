<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r,func_get_args()];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x,func_get_args()];} static function __callStatic($n,$x){return [$n,$x];}}
class X extends Exception{} class AO extends ArrayObject{}
$o=new C;$mm='m';$cc='C';$ff='f';$M=new M;$nul=null;
class D extends C{ static function viaParent(...$x){return parent::s(...$x);} static function viaSelf(...$x){return self::sv(...$x);} static function viaStatic(...$x){return static::s(...$x);} function viaParentM(...$x){return parent::v(...$x);} static function mk(...$x){return (new static(...$x))->p;}}

t(fn()=>$o?->m(...['b'=>1],...[7],b: 4));
t(fn()=>$o?->v(...['b'=>1],...[7],b: 4));
t(fn()=>$M?->zz(...['b'=>1],...[7],b: 4));
t(fn()=>$nul?->m(...['b'=>1],...[7],b: 4));
t(fn()=>(new X(...['b'=>1],...[7],b: 4))->getMessage());
t(fn()=>count(new AO(...['b'=>1],...[7],b: 4)));
t(fn()=>(new class(...['b'=>1],...[7],b: 4){public $p;function __construct($a=1,$b=2){$this->p=[$a,$b];}})->p);
t(fn()=>(new class(...['b'=>1],...[7],b: 4) extends C{})->p);
t(fn()=>D::viaParent(...['b'=>1],...[7],b: 4));
t(fn()=>D::viaSelf(...['b'=>1],...[7],b: 4));
t(fn()=>D::viaStatic(...['b'=>1],...[7],b: 4));
t(fn()=>(new D)->viaParentM(...['b'=>1],...[7],b: 4));
t(fn()=>D::mk(...['b'=>1],...[7],b: 4));
t(fn()=>\f(...['b'=>1],...[7],b: 4));
t(fn()=>namespace\f(...['b'=>1],...[7],b: 4));
