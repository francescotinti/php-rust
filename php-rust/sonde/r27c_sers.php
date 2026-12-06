<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

class S1{public $a;public $b;public $c; function __sleep(){return ['a','b'];}}
class S2{public $a;public $b; function __serialize():array{return ['x'=>&$this->a,'y'=>&$this->a,'z'=>$this->b];} function __unserialize(array $d):void{$this->a=$d;}}
class S3{public $o1;public $o2;protected $p;private $q; function __construct(){$this->p=[1];$this->q=&$this->p;} function __sleep(){return ['o1','o2','p','q'];}}
class S4 implements Serializable{public $d; function serialize(){return serialize($this->d);} function unserialize($s){$this->d=unserialize($s);} function __serialize():array{return ['d'=>$this->d];} function __unserialize(array $a):void{$this->d=$a['d'];}}
class S5{public float|string $f=1.5; public ?S5 $n=null; function __sleep(){return ['f','n','zz'];}}
class S6 extends S1{public $d; function __sleep(){return array_merge(parent::__sleep(),['d']);}}
t(function(){$o=new S1;$o->a=[1];$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S1;$v=5;$o->a=&$v;$o->b=&$v;$u=unserialize(serialize($o));$u->a=9;return [$u->b,serialize($o)];});
t(function(){$o=new S1;$x=new stdClass;$o->a=$x;$o->b=$x;return serialize($o);});
t(function(){$o=new S1;$o->a=$o;$o->b=&$o->a;return serialize($o);});
t(function(){$o=new S1;$o->a=[&$o->b];$o->b=1;return serialize($o);});
t(function(){$o=new S2;$o->a=3;$o->b=[1];return serialize($o);});
t(function(){$o=new S2;$o->a=3;$u=unserialize(serialize($o));$u->a['x']=7;return d($u->a);});
t(function(){$o=new S3;return str_replace("\0","~",serialize($o));});
t(function(){$o=new S3;$o->o1=$o;$o->o2=[$o,&$o->o1];return str_replace("\0","~",serialize($o));});
t(function(){$o=new S3;$u=unserialize(serialize($o));return str_replace("\0","~",serialize($u));});
t(function(){$o=new S4;$o->d=[1,2];return serialize([$o,$o]);});
t(function(){$o=new S5;return @serialize($o);});
t(function(){$o=new S5;$o->n=$o;return @serialize([$o,&$o->f]);});
t(function(){$o=new S6;$o->a=1;$o->d=&$o->a;return serialize($o);});
t(function(){$a=[1];$a[]=&$a[0];$o=new S1;$o->a=$a;$o->b=&$o->a[0];return serialize($o);});
t(function(){$o=new S1;$o->a=1;$arr=[$o,$o,&$o->a];return serialize($arr);});
t(function(){$o=new S1;$o->a="x";$o->b=&$o->a;$w=[&$o->a,$o];return serialize($w);});
t(function(){$o=new S1;$o->a=new S2;$o->a->a=&$o->b;$o->b=4;return serialize($o);});
t(function(){$o=new S1;$o->a=fn()=>1;return tr(fn()=>serialize($o));});
t(function(){$o=new S1;$o->a=1.0;$o->b=&$o->a;$u=unserialize(serialize($o));$u->b=2.5;return d($u);});
t(function(){$o=new S1;$o->c=5;$o->a=&$o->c;$o->b=&$o->c;return serialize($o);});
t(function(){$o=new ArrayObject([1,2]);return serialize($o);});
t(function(){$o=new ArrayObject([1,2]);$v=3;$o['r']=&$v;return tr(fn()=>serialize($o));});
t(function(){$o=new SplObjectStorage;$k=new S1;$k->a=1;$k->b=&$k->a;$o[$k]=$k;return serialize($o);});
t(function(){$o=new S1;$o->a=[1,2];$o->b=&$o->a;return var_export(unserialize(serialize($o)),true);});
t(function(){$o=new S1;$o->a=&$GLOBALS['gv'];$GLOBALS['gv']=7;$o->b=&$GLOBALS['gv'];return serialize($o);});
t(function(){$o=new S1;$r=1;$o->a=&$r;$c=clone $o;$c->b=&$c->a;return [serialize($o),serialize($c)];});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;return json_encode(["k"=>1]);});
t(function(){$o=new S1;$o->a=1;$o->b=&$o->a;return [json_encode($o),var_export($o,true)];});
t(function(){$o=new S1;$o->a=[new S1];$o->a[0]->a=&$o->b;$o->a[0]->b=&$o->b;$o->b='q';return serialize($o);});
