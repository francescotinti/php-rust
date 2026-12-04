<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
class Sl{ public $a; public $b; public $c; function __sleep(){return ['a','b'];} }
class Se{ public $a; public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->b,'x'=>$this->a];} function __unserialize(array $d):void{$this->a=$d['a'];$this->b=$d['b'];} }
class Pl{ public $a; public $b; }
class Pv{ private $p=1; protected $q=2; public $r=3; function __sleep(){return ['p','q','r'];} }
class Bad{ public $a=1; function __sleep(){return ['a','nope'];} }
class Bad2{ function __sleep(){return 5;} }
class Bad3{ function __serialize():array{throw new LogicException('no');} }
class Nest{ public $kids=[]; public $self; function __sleep(){return ['kids','self'];} }
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=&$v;return serialize($o);});
t(function(){$o=new Sl;$o->a=[1];$o->b=&$o->a;return serialize($o);});
t(function(){$o=new Sl;$x=new Pl;$o->a=$x;$o->b=$x;return serialize($o);});
t(function(){$o=new Sl;$o->a=$o;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new Se;$v='s';$o->a=&$v;$o->b=&$v;return serialize($o);});
t(function(){$o=new Se;$o->a=1;$o->b=2;return serialize($o);});
t(function(){$o=new Se;$o->a=1;$o->b=2;serialize($o);$o->a=5;return [$o->a,$o->b];});
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=&$v;$u=unserialize(serialize($o));$u->a=9;return [$u->a,$u->b,$u->c];});
t(function(){$o=new Se;$v=1;$o->a=&$v;$o->b=&$v;$u=unserialize(serialize($o));return [$u->a,$u->b];});
t(function(){$o=new Sl;$o->a=1;$o->b=2;$arr=[$o,$o,&$o->a];return serialize($arr);});
t(function(){$o=new Sl;$o->a=1;$arr=[&$o->a,&$o->a,$o];return serialize($arr);});
t(function(){$o=new Sl;$o->a=1;$r=&$o->a;$arr=[$o,&$r];$u=unserialize(serialize($arr));$u[1]=7;return [$u[0]->a,serialize($arr)];});
t(fn()=>serialize(new Pv));
t(fn()=>serialize(new Bad));
t(fn()=>serialize(new Bad2));
t(fn()=>serialize(new Bad3));
t(function(){$n=new Nest;$k=new Nest;$n->kids=[$k,$k];$k->self=$n;$n->self=&$n->kids;return serialize($n);});
t(function(){$n=new Nest;$k=new Sl;$v=3;$k->a=&$v;$k->b=&$v;$n->kids=[$k,&$v];return serialize($n);});
t(function(){$a=[1];$b=[&$a,&$a];$o=new Sl;$o->a=$b;$o->b=&$a;return serialize($o);});
t(function(){$o=new Sl;$o->a=new ArrayObject([1]);$o->b=$o->a;return serialize($o);});
t(function(){$o=new Sl;$o->a=new SplObjectStorage;$o->a[$o]=1;$o->b=&$o->a;return strlen(serialize($o))>10;});
t(function(){$o=new Pl;$v=1;$o->a=&$v;$o->b=&$v;return serialize($o);});
t(function(){$o=new Sl;$o->a=1.0;$o->b=&$o->a;$s=serialize($o);$o->a=2;return [$s,$o->b];});
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=&$v;$s=serialize($o);$v=2;return [$s,$o->a,$o->b,serialize($o)];});
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=&$v;$s=serialize([$o,$o]);return $s;});
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=$v;return serialize($o);});
t(function(){$o=new Sl;$o->a='x';$c=clone $o;$c->b=&$c->a;return [serialize($o),serialize($c)];});
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=&$v;return var_export(unserialize(serialize($o)),true);});
t(function(){$o=new Se;$v=[1];$o->a=&$v;$o->b=&$v;$s=serialize($o);$v[]=2;return [$s,$o->a];});
t(function(){$o=new Sl;$v=1;$o->a=&$v;$o->b=&$v;return json_encode($o).serialize((array)$o);});
