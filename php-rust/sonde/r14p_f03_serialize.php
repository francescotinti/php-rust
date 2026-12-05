<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

class SL{public $a;public $b;public $c; function __sleep(){return ['a','b'];} }
class SS{public $a;public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->a,'c'=>$this->b];} function __unserialize(array $d):void{$this->a=$d;} }
class SN{public $o;public $p;}
class SF{public float|string $fs="a"; public ?SF $n=null; function __sleep(){return ['fs','n'];}}
class SP{private $x=1;protected $y=2;public $z=3; function __sleep(){return ['x','y','z'];}}
class SC extends SP{private $x=9; function __sleep(){return array_merge(parent::__sleep(),["\0SP\0x"]);}}
class SB{public $v; function __sleep(){return ['nope'];}}
class SE{public $v; function __sleep(){return 5;}}
class ST{public $v; function __sleep(){throw new Exception("sl");}}
t(function(){$o=new SL;$o->a=[1];$o->b=&$o->a;return serialize($o);});
t(function(){$o=new SL;$x=5;$o->a=&$x;$o->b=&$x;return serialize($o);});
t(function(){$o=new SL;$o->a=new stdClass;$o->b=$o->a;return serialize($o);});
t(function(){$o=new SL;$o->a=$o;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new SL;$x=5;$o->a=&$x;$o->b=&$x;$u=unserialize(serialize($o));$u->a=9;return [$u->a,$u->b];});
t(function(){$o=new SL;$x=5;$o->a=&$x;$o->b=&$x;$arr=[$o,$o,&$x];return serialize($arr);});
t(function(){$o=new SL;$x=[1,2];$o->a=&$x;$arr=[&$x,$o];return serialize($arr);});
t(function(){$o=new SL;$x=[1,2];$o->a=&$x;$arr=[&$x,$o];$u=unserialize(serialize($arr));$u[0][]=3;return $u[1]->a;});
t(function(){$o=new SS;$o->a=1;$o->b=2;return serialize($o);});
t(function(){$o=new SS;$o->a=1;$o->b=new SS;return serialize([$o,$o]);});
t(function(){$o=new SS;$o->a=1;$u=unserialize(serialize($o));$u->a['a']=7;return $u->a;});
t(function(){$n=new SN;$s=new SL;$s->a=1;$n->o=$s;$n->p=$s;return serialize($n);});
t(function(){$n=new SN;$s=new SL;$s->a=1;$n->o=$s;$n->p=&$n->o;return serialize($n);});
t(function(){$n=new SN;$x=1;$n->o=&$x;$n->p=&$x;return serialize($n);});
t(function(){$f=new SF;$f->n=new SF;$f->n->n=$f;return serialize($f);});
t(function(){$f=new SF;$f->fs=1.0;$r=&$f->fs;return serialize($f);});
t(function(){$f=new SF;$r=&$f->fs;$g=[&$r,$f];return serialize($g);});
t(fn()=>serialize(new SP));
t(fn()=>serialize(new SC));
t(fn()=>@serialize(new SB));
t(fn()=>serialize(new SB));
t(fn()=>@serialize(new SE));
t(fn()=>serialize(new ST));
t(function(){$a=[1];$b=[&$a,&$a];return serialize($b);});
t(function(){$a=new ArrayObject([1]);$x=5;$a['r']=&$x;return serialize($a);});
t(function(){$o=new SL;$o->a=function(){};return serialize($o);});
t(function(){$o=new SL;$o->a=1;$o->b=2;$o->c=3;return var_export(unserialize(serialize($o)),true);});
t(function(){$o=new SL;$o->a=[new SL,new SL];$o->b=&$o->a[0];return serialize($o);});
t(function(){$o=new SL;$o->a=['k'=>1];$o->b=&$o->a['k'];return serialize($o);});
t(function(){$o=new SL;$o->a=['k'=>1];$o->b=&$o->a['k'];$u=unserialize(serialize($o));$u->b=5;return $u->a;});
t(function(){$o=new SL;$o->dyn=1;return serialize($o);});
t(function(){$o=new SL;$x=1;$o->a=&$x;unset($x);return serialize($o);});
t(function(){$o=new SL;$x=1;$o->a=&$x;$o->b=&$x;return json_encode($o).var_export($o,true);});
t(function(){$o=new SL;$x=1;$o->a=&$x;$o->b=&$x;$c=clone $o;$c->a=2;return [$o->b,$c->b,$x];});

