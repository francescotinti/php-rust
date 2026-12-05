<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function d($v){return gettype($v).":".json_encode($v);}
class S{function __toString(){return "7";}}
class A{ public float|string $fs="a"; public float $f=0.0; public ?float $qf=null; private float|string $pv="p"; public int|string $is=0; public string $s="";
 function setThis($v){$this->fs=$v;return d($this->fs);} function setF($v){$this->f=$v;return d($this->f);} function setPv($v){$this->pv=$v;return d($this->pv);} function getPv(){return d($this->pv);}
 function setAll($v){$this->fs=$v;$this->f=$v;$this->qf=$v;return d([$this->fs,$this->f,$this->qf]);}
 function loop($n,$v){for($i=0;$i<$n;$i++){$this->fs=$v;$this->f=$i;}return d([$this->fs,$this->f]);}
 function link(){$this->fs=&$this->is;} function setS($v){$this->s=$v;return d($this->s);} }
class B extends A{ private int $pv=0; public float|string $own="o"; function setPvB($v){$this->pv=$v;return d($this->pv);} function setOwn($v){$this->own=$v;return d($this->own);} }
class C extends A{ function __set($n,$v){echo "[__set $n]";} function __get($n){echo "[__get $n]";return null;} function un(){unset($this->fs);} }
class U{ public $fs; public $f; function setThis($v){$this->fs=$v;return d($this->fs);} }
class RO{ function __construct(public readonly float|string $r="r", public readonly float $rf=0.0){} function w($v){return clone($this,['r'=>$v]);} }
class ST{ public static float|string $fs="a"; public static float $f=0.0; static function set($v){static::$fs=$v;self::$f=$v;return d([self::$fs,self::$f]);} }
t(fn()=>(new A)->setThis(5));
t(fn()=>(new A)->setThis("x"));
t(fn()=>(new A)->setThis(1.5));
t(fn()=>(new A)->setThis(null));
t(fn()=>(new A)->setThis(new S));
t(fn()=>(new A)->setF(5));
t(fn()=>(new A)->setF("5"));
t(fn()=>(new A)->setPv(5));
t(fn()=>(new A)->setAll(5));
t(fn()=>(new A)->loop(5,5));
t(fn()=>(new A)->loop(5,"s"));
t(fn()=>(new B)->setThis(5));
t(fn()=>(new B)->setPv(5));
t(fn()=>(new B)->setPvB(5));
t(fn()=>(new B)->setPvB("5"));
t(fn()=>(new B)->setOwn(5));
t(function(){$b=new B;$b->setPv(5);return $b->getPv();});
t(function(){$a=new A;$a->link();$a->fs=5;return d([$a->fs,$a->is]);});
t(function(){$a=new A;$a->link();$a->is=5;return d([$a->fs,$a->is]);});
t(function(){$a=new A;$a->link();$a->fs="q";return d([$a->fs,$a->is]);});
t(function(){$a=new A;$a->link();return $a->setThis(5);});
t(function(){$c=new C;$c->fs=5;return d($c->fs);});
t(function(){$c=new C;$c->un();$c->fs=5;return 1;});
t(function(){$c=new C;$c->un();return $c->setThis(5);});
t(function(){$c=new C;unset($c->fs);$c->fs=5;return 1;});
t(function(){$c=new C;$c->nope=5;return 1;});
t(function(){$r=[];foreach([new A,new U,new B,new A,new U] as $o){$r[]=$o->setThis(5);}return $r;});
t(function(){$r=[];foreach([new U,new A,new U,new B] as $o){$o->fs=5;$r[]=d($o->fs);}return $r;});
t(function(){$r=[];foreach([5,"a",1.5,6,true] as $v){$o=new A;try{$o->fs=$v;$r[]=d($o->fs);}catch(TypeError $e){$r[]="TE";}}return $r;});
t(function(){$r=[];$o=new A;foreach([5,"a",1.5,6] as $v){try{$r[]=$o->setThis($v);}catch(TypeError $e){$r[]="TE";}}return $r;});
t(function(){$r=[];$o=new A;foreach([5,"a",1.5,6] as $v){try{$r[]=$o->setF($v);}catch(TypeError $e){$r[]="TE";}}return $r;});
t(function(){$r=[];$o=new A;foreach([5,"a",new S,6,[]] as $v){try{$r[]=$o->setS($v);}catch(TypeError $e){$r[]="TE";}}return $r;});
t(fn()=>d((new RO(5))->r));
t(fn()=>d((new RO(rf:5))->rf));
t(fn()=>d((new RO)->w(5)->r));
t(fn()=>d((new RO)->w("z")->r));
t(fn()=>ST::set(5));
t(fn()=>ST::set("5"));
t(function(){$r=&ST::$fs;$r=5;return d(ST::$fs);});
t(function(){ST::$fs="a";$x=5;ST::$fs=$x;return d(ST::$fs);});
t(function(){$o=new A;$arr=[$o];$arr[0]->fs=5;return d($o->fs);});
t(function(){$o=new A;$arr=['k'=>['j'=>$o]];$arr['k']['j']->fs=5;return d($o->fs);});
t(function(){$o=new A;$f=fn()=>$o;$f()->fs=5;return d($o->fs);});
t(function(){$o=new A;$p='fs';$o->{$p}=5;$o->{'f'}=6;return d([$o->fs,$o->f]);});
t(function(){$o=new A;foreach(['fs','f','qf'] as $p){$o->$p=5;}return d([$o->fs,$o->f,$o->qf]);});
t(function(){$o=new A;$o->fs=$o->f=$o->qf=5;return d([$o->fs,$o->f,$o->qf]);});
t(function(){$o=new A;list('a'=>$o->fs,'b'=>$o->f)=['a'=>5,'b'=>6];return d([$o->fs,$o->f]);});
t(function(){$o=new A;$o->fs=5;$o->fs=$o->fs+1;return d($o->fs);});
t(function(){$o=new A;$o->f=5;$o->f+=1;$o->f*=2;$o->f**=2;$o->f%=5;return d($o->f);});
t(function(){$o=new A;$o->f=5;$o->f<<=1;return d($o->f);});
t(function(){$o=new A;$o->f=7;$o->f|=1;return d($o->f);});
t(function(){$o=new A;$o->f=7;$o->f.="1";return d($o->f);});
t(function(){$o=new A;$o->f=7;$o->f++;++$o->f;$o->f--;return d($o->f);});
t(function(){$o=new A;$o->qf++;return d($o->qf);});
t(function(){$o=new A;$o->is++;$o->is.="x";$o->is++;return d($o->is);});
t(function(){$o=new A;$o->is=PHP_INT_MAX;$o->is++;return d($o->is);});
t(function(){$o=new A;$r=&$o->f;$r=5;$r++;return d($o->f);});
t(function(){$o=new A;$r=&$o->f;$r="5";return d($o->f);});
t(function(){$o=new A;$r=&$o->f;$r="x";return d($o->f);});
t(function(){$o=new A;$a=[&$o->f];$a[0]=5;return d($o->f);});
t(function(){$o=new A;$fn=function(&$x){$x=5;};$fn($o->f);return d($o->f);});
t(function(){$o=new A;$fn=function(&$x){$x=5;};$fn($o->fs);return d($o->fs);});
t(function(){$o=new A;$fn=function(&$x){$x="s";};$fn($o->f);return d($o->f);});
t(function(){$o=new A;settype($o->f,"integer");return d($o->f);});
t(function(){$o=new A;$o->fs=[1,2][0];return d($o->fs);});
t(function(){$o=new A;$o->fs=intdiv(10,2);return d($o->fs);});
t(function(){$o=new A;$o->fs=strlen("abc");return d($o->fs);});
t(function(){$o=new A;$o->fs=10/2;return d($o->fs);});
t(function(){$o=new A;$o->fs=10%3;return d($o->fs);});
t(function(){$o=new A;$o->fs=-5;return d($o->fs);});
t(function(){$o=new A;$o->fs=0;return d($o->fs);});
t(function(){$o=new A;$o->fs=A::class;return d($o->fs);});

