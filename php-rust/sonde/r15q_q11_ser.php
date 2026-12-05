<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

class S1{public $a;public $b;public $c; function __sleep(){return ['a','b'];}}
class S2{public $a;public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->b,'x'=>$this->a];} function __unserialize(array $d):void{$this->a=$d['a'];$this->b=$d['b'];}}
class S3{public $o;public $p; function __sleep(){return ['o','p'];}}
class S4 implements Serializable{public $d; function serialize(){return serialize($this->d);} function unserialize($s){$this->d=unserialize($s);} function __serialize():array{return ['d'=>$this->d];} function __unserialize(array $a):void{$this->d=$a['d'];}}
class S5{private $pv=1;protected $pt=2;public $pb=3; function __sleep(){return ['pv','pt','pb'];} function link(){$this->pt=&$this->pv;return $this;}}
class S6 extends S5{function __sleep(){return ['pb','nope'];}}
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S1;$x=[1];$o->a=&$x;$o->b=&$x;return serialize($o);});
t(function(){$o=new S1;$x=[1];$o->a=&$x;$o->b=&$x;$u=unserialize(serialize($o));$u->a[]=2;return $u->b;});
t(function(){$o=new S1;$o->a=new stdClass;$o->b=$o->a;return serialize($o);});
t(function(){$o=new S1;$o->a=$o;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S1;$o->a=1;$o->c=&$o->a;return serialize($o);});
t(function(){$o=new S1;$o->a=1;$o->c=&$o->a;return serialize([$o,&$o->a]);});
t(function(){$o=new S2;$o->a=[1];$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S2;$o->a=5;return serialize([$o,$o]);});
t(function(){$o=new S2;$o->a=5;$u=unserialize(serialize($o));return [$u->a,$u->b];});
t(function(){$o=new S3;$o->o=new S1;$o->o->a=1;$o->o->b=&$o->o->a;$o->p=$o->o;return serialize($o);});
t(function(){$o=new S3;$x=1;$o->o=&$x;$o->p=&$x;$a=[$o,&$x];return serialize($a);});
t(function(){$o=new S4;$o->d=[1,2];return serialize($o);});
t(function(){return serialize(new S5);});
t(function(){return serialize((new S5)->link());});
t(function(){$u=unserialize(serialize((new S5)->link()));return print_r($u,true);});
t(function(){return @serialize(new S6);});
t(function(){$e=[];set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});$r=serialize(new S6);restore_error_handler();return [$r,$e];});
t(function(){$a=[1];$b=[&$a,&$a];return serialize($b);});
t(function(){$o=new S1;$o->a=[1,2];$o->b=&$o->a[0];return serialize($o);});
t(function(){$o=new S1;$o->a=1.0;$o->b=&$o->a;$u=unserialize(serialize($o));$u->a=2;return $u->b;});
t(function(){$o=new S1;$o->a="s";$o->b=&$o->a;return var_export(unserialize(serialize($o)),true);});
t(function(){$o=new ArrayObject([1]);$x=5;$o->p=&$x;$o->q=&$x;return serialize($o);});
t(function(){$o=new SplObjectStorage;$a=new S1;$o[$a]=1;return serialize($o);});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;return json_encode([var_export($o,true),$o==unserialize(serialize($o))]);});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;$c=clone $o;$c->a=7;return [$o->b,$c->b,serialize($c)];});
