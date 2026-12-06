<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

function w1(float|string $a){return d($a);} function w2(?float $a=null,float|string ...$r){return d($a,$r);} function w3(float|string|null $a=5){return d($a);}
function w4(float|bool $a){return d($a);} function w5(float|array $a){return d($a);}
class W{ public float|string $p=1.5; public static float|string $sp=1.5; function __construct(public float|string $c=2.5, public float|null|string $n=null){}
 function m(float|string $a):float|string{return $a;} static function s(float|string ...$a){return d($a);} function r(int $x):float|string{return $x;}
 public float|string $h{set(float|string $v){$this->h=$v;} get=>$this->h;} }
t(function(){return tr(fn()=>w1(5));});
t(function(){return tr(fn()=>w1(PHP_INT_MAX));});
t(function(){return tr(fn()=>w1(a:5));});
t(function(){return tr(fn()=>w1(...['a'=>5]));});
t(function(){return tr(fn()=>w1(...[5]));});
t(function(){return tr(fn()=>call_user_func('w1',5));});
t(function(){return tr(fn()=>call_user_func_array('w1',[5]));});
t(function(){return tr(fn()=>call_user_func_array('w1',['a'=>5]));});
t(function(){return tr(fn()=>array_map('w1',[5,'5',5.5]));});
t(function(){return tr(fn()=>w2(5,6,'7',r:8));});
t(function(){return tr(fn()=>w2(...[1,2],...['k'=>3]));});
t(function(){return tr(fn()=>w2(a:1));});
t(function(){return tr(fn()=>w3());});
t(function(){return tr(fn()=>w3(null));});
t(function(){return tr(fn()=>w3(7));});
t(function(){return tr(fn()=>w4(5));});
t(function(){return tr(fn()=>w4(0));});
t(function(){return tr(fn()=>w5(5));});
t(function(){return tr(function(){$f='w1';return $f(5);});});
t(function(){return tr(function(){$f=w1(...);return $f(5);});});
t(function(){return tr(fn()=>(new W)->m(5));});
t(function(){return tr(fn()=>(new W)->r(5));});
t(function(){return tr(fn()=>W::s(1,2.5,'x',k:4));});
t(function(){return tr(fn()=>d((new W(5))->c));});
t(function(){return tr(fn()=>d((new W(n:5))->n));});
t(function(){return tr(fn()=>d((new W(...['c'=>5,'n'=>6]))));});
t(function(){return tr(function(){$o=new W;$o->p=5;return d($o->p);});});
t(function(){return tr(function(){W::$sp=5;return d(W::$sp);});});
t(function(){return tr(function(){$o=new W;$o->p=5;$o->p+=1;return d($o->p);});});
t(function(){return tr(function(){$o=new W;$o->p=5;$o->p++;return d($o->p);});});
t(function(){return tr(function(){$o=new W;$r=&$o->p;$r=5;return d($o->p);});});
t(function(){return tr(function(){$o=new W;$o->h=5;return d($o->h);});});
t(function(){return tr(function(){$o=new W;foreach([1,2] as $o->p){}return d($o->p);});});
t(function(){return tr(function(){$o=new W;[$o->p,$o->c]=[3,4];return d($o->p,$o->c);});});
t(function(){return tr(function(){$o=new W;$o->p=5;return serialize($o);});});
t(function(){return tr(function(){$o=new W;$n='p';$o->{$n}=7;return d($o);});});
t(function(){return tr(function(){$o=new W;$c=clone $o;$c->c=9;return d($c->c,$o->c);});});
t(function(){return tr(fn()=>d(unserialize('O:1:"W":1:{s:1:"p";i:5;}')->p));});
t(function(){return tr(function(){$o=new W;$f=function(){$this->p=6;return d($this->p);};return $f->call($o);});});
t(function(){return tr(function(){$o=new W;$a=['p'=>5];foreach($a as $k=>$v){$o->$k=$v;}return d($o->p);});});
t(function(){return tr(fn()=>(fn(float|string $x)=>d($x))(5));});
t(function(){return tr(fn()=>(new ReflectionProperty('W','p'))->setValue($o=new W,5)??d($o->p));});
