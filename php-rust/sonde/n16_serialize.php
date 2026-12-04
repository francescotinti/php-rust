<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class Sa{public $a; public $b; function __construct(){$this->a=1;$this->b=&$this->a;} function __sleep(){return ['a','b'];}}
class Sb{public $v; public $w; function __construct($x){$this->v=$x;} function __serialize():array{$x=$this->v;return ['x'=>&$x,'y'=>&$x,'z'=>$x];} function __unserialize(array $d){$this->v=$d['x'];$this->w=$d;}}
class Sc{public float|string $fs="a"; public string $s="a"; function __sleep(){return ['fs','s'];}}
class Sd{public $l; function __serialize():array{return ['l'=>$this->l];} function __unserialize(array $d){$this->l=$d['l'];}}
class Se{public $arr=[]; function __sleep(){return ['arr'];}}
t(fn()=>serialize(new Sa));
t(fn()=>serialize(new Sb("v")));
t(function(){$a=[];for($i=0;$i<120;$i++){$a[]=new Sb("v$i");}$s=serialize($a);return d(substr_count($s,'R:'),substr_count($s,'r:'),strlen($s),md5($s));});
t(function(){$a=[];for($i=0;$i<120;$i++){$a[]=new Sb("v$i");}$s=serialize($a);$u=unserialize($s);return d($u[0]->v,$u[119]->v,count($u),$u[7]->w);});
t(function(){$o=new Sc;$o->s=&$o->fs;$s=serialize($o);$u=unserialize($s);try{$u->fs=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $s.$r.d($u->fs,$u->s);});
t(function(){$o=new Sc;$s=serialize($o);$u=unserialize($s);$u->fs=5;return $s.d($u->fs,$u->s);});
t(function(){$x=1;$o=new Sd;$o->l=[&$x,&$x,[&$x]];$s=serialize($o);$u=unserialize($s);$u->l[0]=9;return $s.d($u->l);});
t(function(){$x=1;$y=2;$o=new Sd;$p=new Sd;$o->l=[&$x,&$y];$p->l=[&$y,&$x];$s=serialize([$o,$p]);$u=unserialize($s);$u[0]->l[0]=9;return $s.d($u[0]->l,$u[1]->l);});
t(function(){$o=new Se;$o->arr=[1,2];$o->arr[2]=&$o->arr[0];$s=serialize($o);return $s;});
t(function(){$o=new Sa;$p=new Sa;$p->a=&$o->a;$s=serialize([$o,$p,$o]);$u=unserialize($s);$u[0]->a=7;return $s.d($u[1]->a,$u[1]->b,$u[2]->b);});
t(function(){$a=[];for($i=0;$i<60;$i++){$o=new Sa;$o->a="s$i";$a[]=$o;}$s1=serialize($a);$s2=serialize($a);return d($s1===$s2,substr_count($s1,'R:'),md5($s1));});
t(function(){$o=new Sd;$x=new Sc;$x->s=&$x->fs;$o->l=[$x,$x,&$x->fs];$s=serialize($o);$u=unserialize($s);return $s;});
t(function(){$o=new Sd;$o->l=[];$o->l[0]=&$o->l;$s=@serialize($o);return strlen($s)>0;});
t(function(){$o=new Sb(new Sb("in"));$s=serialize([$o,$o]);$u=unserialize($s);return $s.d($u[0]===$u[1],$u[0]->v->v);});
t(function(){$a=new ArrayObject([1]);$x=5;$o=new Sd;$o->l=['a'=>&$x,'ao'=>$a,'b'=>&$x];return serialize($o);});
t(function(){$o=new Sc;$o->fs=5.0;$o2=new Sc;$o2->fs=&$o->fs;$s=serialize([$o,$o2]);$u=unserialize($s);try{$u[0]->fs=6;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $s.$r.d($u[0]->fs,$u[1]->fs);});
