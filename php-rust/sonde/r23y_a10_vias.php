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

t(fn()=>$o?->m(...[5],b: 6));
t(fn()=>$o?->v(...[5],b: 6));
t(fn()=>$M?->zz(...[5],b: 6));
t(fn()=>$nul?->m(...[5],b: 6));
t(fn()=>(new X(...[5],b: 6))->getMessage());
t(fn()=>count(new AO(...[5],b: 6)));
t(fn()=>(new class(...[5],b: 6){public $p;function __construct($a=1,$b=2){$this->p=[$a,$b];}})->p);
t(fn()=>(new class(...[5],b: 6) extends C{})->p);
t(fn()=>D::viaParent(...[5],b: 6));
t(fn()=>D::viaSelf(...[5],b: 6));
t(fn()=>D::viaStatic(...[5],b: 6));
t(fn()=>(new D)->viaParentM(...[5],b: 6));
t(fn()=>D::mk(...[5],b: 6));
t(fn()=>\f(...[5],b: 6));
t(fn()=>namespace\f(...[5],b: 6));
