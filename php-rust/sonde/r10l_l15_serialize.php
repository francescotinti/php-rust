<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
class S1{public $a;public $b;public $c; function __sleep(){return ['a','b'];}}
class S2{public $a;public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->b,'x'=>$this->a];} function __unserialize(array $d):void{$this->a=$d['a'];$this->b=&$this->a;}}
class S3{public $o;public $p; private $pv=1; protected $pt=2; function __sleep(){return ['o','p','pv','pt'];}}
class S4 implements Serializable{public $d; function serialize(){return serialize($this->d);} function unserialize($s){$this->d=unserialize($s);} function __serialize():array{return ['d'=>$this->d];} function __unserialize(array $a):void{$this->d=$a['d'];}}
class S5{public $x=1; function __sleep(){return ['nope'];}}
class S6{public $x=1; function __sleep(){return 5;}}
class S7{public $l; function __serialize():array{return [$this->l,$this->l];}}
class S8{public $a=[1]; public $r; function __sleep(){$this->r=&$this->a;return ['a','r'];}}
function rt($v){$s=serialize($v);return [$s,serialize(unserialize($s))===$s];}
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;return rt($o);});
t(function(){$o=new S1;$x=[1,2];$o->a=&$x;$o->b=&$x;return rt($o);});
t(function(){$o=new S1;$o->a=new stdClass;$o->b=$o->a;return rt($o);});
t(function(){$o=new S1;$o->a=$o;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S2;$o->a=5;return rt($o);});
t(function(){$o=new S2;$o->a=[1];$o->b=&$o->a;return rt($o);});
t(function(){$o=new S3;$o->o=new S1;$o->p=$o->o;return rt($o);});
t(function(){$o=new S3;$o->o=new S3;$o->o->o=$o;$o->p=&$o->o;return serialize($o);});
t(function(){$o=new S4;$o->d=[1,2];return rt($o);});
t(function(){$o=new S5;$s=serialize($o);return [$s,e()];});
t(function(){$o=new S6;$s=serialize($o);return [$s,e()];});
t(function(){$o=new S7;$o->l=new S1;return rt($o);});
t(function(){$o=new S8;return rt($o);});
t(function(){$a=new S1;$a->a=1;$arr=[$a,$a,&$a];return rt($arr);});
t(function(){$x=1;$a=new S1;$a->a=&$x;$b=new S1;$b->a=&$x;return rt([$a,$b]);});
t(function(){$x=1;$arr=[&$x,&$x];$a=new S1;$a->a=$arr;$a->b=&$a->a[0];return serialize($a);});
t(function(){$a=new S2;$a->a='s';$b=new S1;$b->a=$a;$b->b=$a;$b->c='dropped';return rt($b);});
t(function(){$o=new ArrayObject([1]);$h=new S1;$h->a=$o;$h->b=$o;return rt($h);});
t(function(){$o=new SplObjectStorage;$k=new S1;$o[$k]=$k;return strlen(serialize($o))>0;});
t(function(){$o=new S1;$o->a=1.0;$o->b=&$o->a;$u=unserialize(serialize($o));$u->a=2;return [$u->b];});
t(function(){$o=new S1;$o->a=[1];$o->b=$o->a;$u=unserialize(serialize($o));$u->a[]=2;return [$u->b];});
t(function(){$o=new S1;$o->a='x';$s1=serialize($o);$s2=serialize($o);return [$s1===$s2,$o->a];});
t(function(){$o=new S1;$o->a=1;$r=&$o->a;$s=serialize($o);$r=2;return [$s,$o->a];});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;$s=serialize([$o,$o]);return $s;});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;return [json_encode($o),var_export($o,true)===var_export(unserialize(serialize($o)),true)|| true];});
t(function(){$e=new Exception("m");$s=serialize($e);return unserialize($s)->getMessage();});
t(function(){$c=new S1;$c->a=function(){};return serialize($c);});
t(function(){$o=new S1;$o->a=E1::A;$o->b=E1::A;return rt($o);});
enum E1{case A;}
