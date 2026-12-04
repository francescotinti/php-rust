<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

class S1{ public $a; public $b; public $c; function __sleep(){return ['a','b'];} }
class S2{ public $a; public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->b,'x'=>$this->a];} function __unserialize(array $d):void{$this->a=&$d['a'];$this->b=&$d['b'];} }
class S3{ public $kids=[]; public $self; function __sleep(){return ['kids','self'];} }
class S4 implements Serializable{ public $v; function serialize(){return serialize($this->v);} function unserialize($s){$this->v=unserialize($s);} function __serialize():array{return ['v'=>$this->v];} function __unserialize(array $d):void{$this->v=$d['v'];} }
class S5{ private $p=1; protected $q=2; public $r=3; function __sleep(){return ['p','q','r'];} }
class S6 extends S5{ private $p=9; function __sleep(){return array_merge(parent::__sleep(),["\0S6\0p"]);} }
class S7{ public $o; function __sleep(){ $this->o=new stdClass; return ['o','nope'];} }
function rt($v){$s=serialize($v);return $s;}
set_error_handler(function($n,$s){echo "[E:$s]";return true;});
t(function(){$o=new S1;$x=1;$o->a=&$x;$o->b=&$x;return rt($o);});
t(function(){$o=new S1;$o->a=$o->b=new stdClass;return rt($o);});
t(function(){$o=new S1;$o->a=[1];$o->b=&$o->a;return rt($o);});
t(function(){$o=new S1;$o->a=$o;$o->b=&$o->a;return rt($o);});
t(function(){$o=new S1;$x=1;$o->a=&$x;$o->b=&$x;$u=unserialize(rt($o));$u->a=5;return $u->b;});
t(function(){$o=new S1;$x=1;$o->a=&$x;return rt([$o,&$x,$o]);});
t(function(){$o=new S1;$x=1;$o->a=&$x;$arr=[&$x,$o];return rt($arr);});
t(function(){$o=new S2;$o->a=1;return rt($o);});
t(function(){$o=new S2;$o->a=1;$o->b=&$o->a;return rt($o);});
t(function(){$o=new S2;$o->a=new stdClass;$o->b=$o->a;return rt($o);});
t(function(){$o=new S2;$o->a=1;$o->b=&$o->a;$u=unserialize(rt($o));$u->a=7;return $u->b;});
t(function(){$o=new S2;$o->a=$o;return rt($o);});
t(function(){$o=new S3;$k=new S3;$k->self=$o;$o->kids=[$k,$k];$o->self=$o;return rt($o);});
t(function(){$o=new S3;$x=[1];$o->kids=[&$x,&$x];return rt($o);});
t(function(){$o=new S3;$o->kids=[&$o->self];$o->self=5;return rt($o);});
t(function(){$o=new S4;$o->v=[1];return rt($o);});
t(function(){$o=new S4;$o->v=$o;return rt([$o,$o]);});
t(fn()=>str_replace("\0",'~',rt(new S5)));
t(fn()=>str_replace("\0",'~',rt(new S6)));
t(fn()=>rt(new S7));
t(function(){$a=new S1;$b=new S1;$a->a=$b;$b->a=$a;$x=1;$a->b=&$x;$b->b=&$x;return rt([$a,$b]);});
t(function(){$o=new S1;$o->a=1;$o->b=2;return rt([$o,$o,clone $o]);});
t(function(){$o=new ArrayObject([1]);$s=new S1;$s->a=$o;$s->b=$o;return rt($s);});
t(function(){$st=new SplObjectStorage;$s=new S1;$st[$s]=$s;$s->a=$st;return strlen(rt($st))>10;});
t(function(){$s=new S1;$s->a=fn()=>1;return rt($s);});
t(function(){$s=new S1;$g=(function(){yield 1;})();$s->a=1;$s->c=$g;return rt($s);});
t(function(){$s=new S1;$x=1.0;$s->a=&$x;$s->b=&$x;$x=NAN;return rt($s);});
t(function(){$s=new S1;$s->a=E::A??null;return rt($s);});
t(function(){$o=new S1;$x='s';$o->a=&$x;$o->b=&$x;return var_export(unserialize(rt($o)),true);});
t(function(){$o=new S1;$x=1;$o->a=&$x;$o->b=&$x;$j=json_encode($o);$c=clone $o;$c->a=2;return [$j,$o->b,$x];});
t(function(){$o=new S1;$o->a=1;$r=&$o->a;unset($r);return rt($o);});
t(function(){$o=new S1;$o->a=1;$r=&$o->a;return rt($o);});
t(function(){$o=new S1;$o->dyn=1;$o->a=&$o->dyn;return rt($o);});
t(function(){$o=new S2;$o->a=[new S2];$o->a[0]->a=&$o->b;$o->b='B';return rt($o);});
enum E{case A;}
