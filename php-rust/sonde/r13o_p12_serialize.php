<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

class S1{public $a;public $b;public $c; function __sleep(){return ['a','b'];}}
class S2{public $a;public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->a,'o'=>$this->b];} function __unserialize(array $d):void{$this->a=$d['a'];$this->b=$d;}}
class S3{public $x; private $p=1; protected $q=2; function __sleep(){return ['x','p','q'];}}
class S4 extends S3{function __sleep(){return ['x','nope'];}}
class S5{public $l=[]; function __sleep(){return ['l'];}}
t(function(){$o=new S1;$v=1;$o->a=&$v;$o->b=&$v;return serialize($o);});
t(function(){$o=new S1;$o->a=[1];$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S1;$x=new stdClass;$o->a=$x;$o->b=$x;return serialize($o);});
t(function(){$o=new S1;$o->a=$o;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->c;return serialize($o);});
t(function(){$o=new S1;$v=1;$o->a=&$v;$o->b=&$v;$u=unserialize(serialize($o));$u->a=9;return [$u->a,$u->b];});
t(function(){$o=new S2;$o->a=5;$o->b=$o;return serialize($o);});
t(function(){$o=new S2;$o->a=[1,2];return serialize([$o,$o]);});
t(function(){$o=new S3;$o->x=&$o->x;return serialize($o);});
t(function(){$o=new S4;return serialize($o);});
t(function(){$o=new S5;$a=1;$o->l=[&$a,&$a];return serialize($o);});
t(function(){$o=new S5;$a=[1];$o->l=['x'=>&$a,'y'=>&$a];$u=unserialize(serialize($o));$u->l['x'][]=2;return $u->l;});
t(function(){$o=new S1;$o->a=new S1;$o->a->a=&$o->b;$o->b=3;return serialize($o);});
t(function(){$o=new S1;$v=1;$o->a=&$v;$o->b=&$v;return serialize([$o,&$v]);});
t(function(){$o=new S1;$v=1;$o->a=&$v;$o->b=&$v;$s=serialize($o);$v=2;return [$s,$o->a];});
t(function(){$o=new S1;$o->a=1;$o->b=2;$s=serialize($o);return [$s,(array)$o];});
t(function(){$a=new ArrayObject([1]);$o=new S1;$o->a=$a;$o->b=$a;return serialize($o);});
t(function(){$o=new S1;$o->a=fn()=>1;return serialize($o);});
t(function(){$o=new S1;$o->a=1.0;$o->b=&$o->a;return var_export(unserialize(serialize($o)),true);});
t(function(){$o=new S1;$x=[];$x[0]=&$x;$o->a=1;return serialize($o);});
t(function(){$o=new S1;$o->a="s";$o->b=&$o->a;$c=clone $o;return serialize($c);});
t(function(){$o=new S5;$o->l=new S5;$o->l->l=$o;return serialize($o);});
t(function(){$o=new S2;$o->a=new S2;return strlen(serialize($o));});
t(function(){$o=new S1;$v=1;$o->a=&$v;unset($v);return serialize($o);});
t(function(){$o=new S1;$o->a=E1::A;$o->b=E1::A;return serialize($o);});
enum E1{case A;}
