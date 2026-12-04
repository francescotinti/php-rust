<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

class W{ public float|string $fs=''; public self|float|null $sf=null; public float|bool $fb=false; public float|array $fa=[]; public ?float $nf=null; public int|float $if=0; public float|string|null $n=null;
 public static float|string $st='';
 function __construct(public float|string $p=1.5, public readonly float|string $ro='r'){}
 function set($v){$this->fs=$v;return $this;} }
function uf(float|string $a){return d($a);} function uf2(float|string ...$a){return d(...$a);} function uf3(float|string|null $a=null){return d($a);}
function ret($v):float|string{return $v;} function &rr(){static $x=1;return $x;}
t(fn()=>d((new W)->set(5)->fs));
t(fn()=>d((new W(5))->p));
t(fn()=>d((new W(ro:5))->ro));
t(fn()=>d((new W(...['p'=>5]))->p));
t(fn()=>d((new W(...[5,6]))->ro));
t(function(){$o=new W;$o->fs=5;$o->sf=5;$o->fb=5;$o->fa=5;$o->nf=5;$o->if=5;$o->n=5;return d($o->fs,$o->sf,$o->fb,$o->fa,$o->nf,$o->if,$o->n);});
t(function(){$o=new W;$o->fs=PHP_INT_MAX;return d($o->fs);});
t(function(){$o=new W;$p='fs';$o->$p=7;return d($o->fs);});
t(function(){$o=new W;$o->fs=7;$o->fs+=1;return d($o->fs);});
t(function(){$o=new W;$o->fs=7;$o->fs++;return d($o->fs);});
t(function(){$o=new W;$o->fs='7';$o->fs++;return d($o->fs);});
t(function(){$o=new W;$o->fs.=5;return d($o->fs);});
t(function(){$o=new W;$o->fs??=5;return d($o->fs);});
t(function(){$o=new W;$o->n??=5;return d($o->n);});
t(function(){$o=new W;[$o->fs,$o->n]=[1,2];return d($o->fs,$o->n);});
t(function(){$o=new W;['a'=>$o->fs]=['a'=>3];return d($o->fs);});
t(function(){$o=new W;foreach([4] as $o->fs);return d($o->fs);});
t(function(){$o=new W;$r=&$o->fs;$r=5;return d($o->fs);});
t(function(){$o=new W;$i=5;$o->fs=&$i;return d($o->fs);});
t(function(){W::$st=5;return d(W::$st);});
t(function(){$c=clone new W;$c->fs=9;return d($c->fs);});
t(function(){$o=new W;$f=function(){$this->fs=3;};$f->call($o);return d($o->fs);});
t(function(){$o=new W;(fn()=>$this->fs=3)->call($o);return d($o->fs);});
t(function(){$o=new W;$x=$o->fs=5;return d($x,$o->fs);});
t(function(){$o=new W;$a=['k'=>$o];$a['k']->fs=5;return d($o->fs);});
t(function(){$o=new W;$o2=new stdClass;$o2->w=$o;$o2->w->fs=5;return d($o->fs);});
t(fn()=>uf(5));
t(fn()=>uf(...[5]));
t(fn()=>uf(a:5));
t(fn()=>uf2(1,2,'x',3));
t(fn()=>uf2(...[1,'k'=>2]));
t(fn()=>uf3(5));
t(fn()=>uf3());
t(fn()=>call_user_func('uf',5));
t(fn()=>call_user_func_array('uf',[5]));
t(fn()=>call_user_func_array('uf',['a'=>5]));
t(fn()=>call_user_func_array('uf2',['a'=>5,'b'=>6]));
t(fn()=>array_map('uf',[5]));
t(fn()=>d(ret(5)));
t(function(){$f='uf';return $f(5);});
t(function(){$f=uf(...);return $f(5);});
t(function(){$i=5;$r=&$i;return uf($r);});
t(function(){$i=5;$a=[&$i];return call_user_func_array('uf',$a).d($i);});
t(function(){$i=5;$a=['a'=>&$i];return call_user_func_array('uf',$a).d($i);});
t(function(){$c=fn(float|string $x)=>d($x);return $c(5).$c(...['x'=>6]);});
t(function(){$c=function(float|string &$x){return d($x);};$i=5;return $c($i);});
t(function(){$o=new W;$o->if=5;$o->nf=5;return d($o->if,$o->nf);});
t(function(){$o=new W;return d(serialize((function(){$o=new W;$o->fs=5;return $o;})()));});
t(function(){$o=unserialize('O:1:"W":1:{s:2:"fs";i:5;}');return d($o->fs);});
t(function(){$o=new W;$rp=new ReflectionProperty('W','fs');$rp->setValue($o,5);return d($o->fs);});
t(function(){$o=new W;foreach(['fs'=>1,'n'=>2] as $k=>$v)$o->$k=$v;return d($o->fs,$o->n);});
t(function(){$o=new W;try{$o->ro=5;}catch(Error $e){return get_class($e).d($o->ro);}});
t(function(){$o=new W;$o->fs=true;return d($o->fs);});
t(function(){$o=new W;$o->fb=5;return d($o->fb);});
t(function(){$o=new W;$o->sf=new W;$o->sf->sf=7;return d($o->sf->sf);});
