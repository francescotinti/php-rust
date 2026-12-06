<?php declare(strict_types=1);
$GLOBALS['W']=[];
set_error_handler(function($n,$s,$f,$l){$m=([2=>'Warning',8=>'Notice',8192=>'Deprecated',16384=>'Deprecated',512=>'Warning',1024=>'Notice'][$n]??$n).': '.$s.'@'.$l;$GLOBALS['W'][]=$m;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_string($k)?$k.'=>':'').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine();}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
function e($x){echo "e$x ";return $x;}
class P{public $v; function __construct($a=1,$b=2,...$r){$this->v=[$a,$b,$r];} function m($a=1,$b=2,...$r){return [$a,$b,$r];} static function s($a=1,$b=2){return [$a,$b];} function q(int $a,$b=2){return [$a,$b];} function r(&$a,$b=2){return [$a,$b];}}
class Q extends P{function __construct(...$x){parent::__construct(...$x);} function m($a=1,$b=2,...$r){return parent::m(a:e(1),a:e(2));} static function s($a=1,$b=2){return parent::s(b:e(1),b:e(2),a:e(3));} function pm(){return parent::m(e(1),a:e(2),a:e(3));} function sm(){return self::s(a:e(1),b:e(2),a:e(3));} function st(){return static::s(e(1),e(2),b:e(3),b:e(4));} function tm(){return $this->m(z:e(1),y:e(2),z:e(3));}}
class T{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
function f($a=1,$b=2,...$r){return [$a,$b,$r];}
t(fn()=>(new P)->m(a:e(1),a:e(2)));
t(fn()=>(new P)->m(e(1),a:e(2)));
t(fn()=>(new P)->m(e(1),e(2),b:e(3),b:e(4)));
t(fn()=>(new P)->m(b:e(1),a:e(2),b:e(3)));
t(fn()=>(new P)->m(z:e(1),z:e(2)));
t(fn()=>(new P)->m(a:e(1),z:e(2),z:e(3),a:e(4)));
t(fn()=>P::s(a:e(1),a:e(2)));
t(fn()=>P::s(b:e(1),a:e(2),a:e(3),b:e(4)));
t(fn()=>P::s(e(1),b:e(2),b:e(3)));
t(fn()=>(new P(a:e(1),a:e(2)))->v);
t(fn()=>(new P(e(1),b:e(2),b:e(3)))->v);
t(fn()=>(new P(q:e(1),q:e(2)))->v);
t(fn()=>(new Q)->m());
t(fn()=>Q::s());
t(fn()=>(new Q)->pm());
t(fn()=>(new Q)->sm());
t(fn()=>(new Q)->st());
t(fn()=>(new Q)->tm());
t(fn()=>(function(){$c='P';return $c::s(a:e(1),a:e(2));})());
t(fn()=>(function(){$c='P';return (new $c(b:e(1),b:e(2)))->v;})());
t(fn()=>(function(){$o=new P;return $o?->m(a:e(1),a:e(2));})());
t(fn()=>(new P)->m(...['a'=>e(1)],a:e(2)));
t(fn()=>(new P)->m(...[e(1)],a:e(2)));
t(fn()=>(new P)->m(...['z'=>e(1)],z:e(2)));
t(fn()=>P::s(...['a'=>e(1),'b'=>e(2)],b:e(3)));
t(fn()=>(new P(...['a'=>e(1)],a:e(2)))->v);
t(fn()=>(new P)->m(...['a'=>e(1)],...['a'=>e(2)]));
t(fn()=>(new P)->m(...['z'=>e(1)],...['z'=>e(2)]));
t(fn()=>(new P)->q(a:e('x'),a:e(2)));
t(fn()=>(new P)->q(a:e(1),a:e('y')));
t(fn()=>(new P)->m(a:e(1),a:throw new Exception('boom')));
t(fn()=>(new T)->zz(a:e(1),a:e(2)));
t(fn()=>T::zz(a:e(1),b:e(2),a:e(3)));
t(fn()=>(new P)->m(a:e(1),b:e(2)));
t(fn()=>(new P)->m(b:e(1),a:e(2),c:e(3),d:e(4)));
t(fn()=>(new P)->m(e(1),e(2),e(3),k:e(4),j:e(5)));
t(fn()=>(new P)->m(...['1'=>e(1)],a:e(2)));
t(fn()=>(new P)->m(a:e(1),A:e(2)));
t(fn()=>(new P)->m(...["a\0x"=>e(1),'a'=>e(2)]));
t(fn()=>(function(){$v=5;return (new P)->r(a:$v,a:$v);})());
t(fn()=>f(...['a'=>e(1)],a:e(2)));
t(fn()=>f(...['z'=>e(1)],z:e(2)));
t(fn()=>(new P)->m(a:e(1),a:e(2),a:e(3)));
t(fn()=>(new P)->m(z:e(1),z:e(2),z:e(3)));
t(fn()=>(new P)->m(a:e(1),b:e(2),a:e(3),b:e(4)));
t(fn()=>(function(){$m='m';return (new P)->$m(...['a'=>e(1)],...['a'=>e(2)]);})());
t(fn()=>(new P)->m(...new ArrayIterator(['a'=>e(1)]),a:e(2)));
