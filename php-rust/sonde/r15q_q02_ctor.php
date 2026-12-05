<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

class D{public $n; function __construct($a,$b=2,public $c=3){L("ctor",$a,$b,$c);$this->n=$a;} function __destruct(){L("dtor",$this->n??'unset');}}
class E extends D{function __construct($x,$y){L("E");parent::__construct(b:$y,a:$x);}}
class E2 extends D{function __construct($x,$y){L("E2");parent::__construct(b:$y);}}
class E3 extends D{function __construct(...$r){L("E3");parent::__construct(...$r);}}
class P{function __construct(public int $a,public readonly float|string $b,protected ?P $p=null){} static function mk(...$r){return new static(...$r);} static function mk2($b){return new self(b:$b);}}
abstract class AB{abstract function m($a,$b); static function f($a,$b){return [$a,$b,static::class];}}
class AC extends AB{function m($a,$b){return [$a,$b];}}
enum En:int{case A=1; static function s($a,$b){return [$a,$b];} function m($a,$b){return [$this->name,$a,$b];} const C=5;}
t(function(){try{new D(b:1);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){try{new D(c:1);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){$o=new D(c:1,a:5);$o=null;return lg();});
t(function(){try{new D(...['b'=>1]);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){$c='D';try{new $c(...['b'=>1]);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){$c='D';try{new $c(b:1);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){new E(1,2);return lg();});
t(function(){try{new E2(1,2);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){try{new E3(b:1);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){try{new E3(c:1,a:2);}catch(Error $e){return [lg(),$e->getMessage()];}return lg();});
t(fn()=>new P(b:5));
t(fn()=>new P(b:5,a:"7"));
t(fn()=>(array)new P(b:5,a:"7"));
t(fn()=>P::mk(b:5));
t(fn()=>(array)P::mk(b:"x",a:1));
t(fn()=>P::mk2(5));
t(fn()=>new P(p:null,b:1));
t(fn()=>new P(a:"x",p:5));
t(fn()=>new P(p:5,a:1,b:1));
t(fn()=>AC::f(b:1));
t(fn()=>AC::f(b:1,a:2));
t(fn()=>AB::f(...['b'=>1]));
t(fn()=>(new AC)->m(b:1));
t(fn()=>En::s(b:1));
t(fn()=>En::A->m(b:1));
t(fn()=>En::A->m(b:1,a:2));
t(fn()=>call_user_func_array([En::A,'m'],['b'=>1]));
t(fn()=>call_user_func_array('En::s',['b'=>1]));
t(fn()=>new class(b:1){function __construct(public $a,public $b){}});
t(fn()=>(array)new class(b:1,a:2){function __construct(public $a,public $b){}});
t(function(){$o=new D(1);try{$o->__construct(b:2);}catch(Error $e){$m=$e->getMessage();}$o=null;return [$m,lg()];});
t(function(){$r=new ReflectionClass('D');try{$r->newInstance(b:1);}catch(Error $e){return [lg(),$e->getMessage()];}});
t(function(){$r=new ReflectionClass('D');$o=$r->newInstanceWithoutConstructor();try{$o->__construct(c:1);}catch(Error $e){$m=$e->getMessage();}$o=null;return [$m,lg()];});
