<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class S1{ public $a; public $b; public $c; function __sleep(){return ['a','b'];} }
class S2{ public $a; public $b; function __serialize():array{return ['a'=>$this->a,'b'=>$this->b];} function __unserialize(array $d):void{$this->a=$d['a'];$this->b=$d['b'];} }
class S3{ public $x; private $y=1; protected $z=2; function __sleep(){return ['x','y','z'];} }
class S4 extends S3{ public $w; function __sleep(){return array_merge(parent::__sleep(),['w']);} }
class S5{ public $list=[]; function __serialize():array{return $this->list;} function __unserialize(array $d):void{$this->list=$d;} }
class S6{ public $o; function __sleep(){return ['o'];} function __wakeup(){$this->woke=1;} public $woke=0; }
class S7{ public $a; function __sleep(){return ['a','nope'];} }
class S8{ public $a=1; function __sleep(){return 5;} }
function rt($v){$s=serialize($v);return [$s,$u=unserialize($s)];}
t(function(){$o=new S1;$x=[1];$o->a=&$x;$o->b=&$x;[$s,$u]=rt($o);$u->a[]=2;return [$s,$u->b];});
t(function(){$o=new S1;$o->a=new stdClass;$o->b=$o->a;[$s,$u]=rt($o);return [$s,$u->a===$u->b];});
t(function(){$o=new S1;$o->a=$o;$o->b=[$o];[$s,$u]=rt($o);return [$s,$u->a===$u,$u->b[0]===$u];});
t(function(){$o=new S2;$x='v';$o->a=&$x;$o->b=&$x;[$s,$u]=rt($o);$u->a='w';return [$s,$u->b];});
t(function(){$o=new S2;$o->a=new stdClass;$o->b=$o->a;[$s,$u]=rt($o);return [$s,$u->a===$u->b];});
t(function(){$o=new S2;$o->a=$o;[$s,$u]=rt($o);return [$s,$u->a===$u];});
t(function(){$o=new S3;$o->x=[1,2];[$s,$u]=rt($o);return [str_replace("\0",'~',$s),$u==$o];});
t(function(){$o=new S4;$o->x='x';$o->w=&$o->x;[$s,$u]=rt($o);$u->w='chg';return [str_replace("\0",'~',$s),$u->x];});
t(function(){$o=new S5;$x=1;$o->list=[&$x,&$x,'k'=>&$x];[$s,$u]=rt($o);$u->list[0]=9;return [$s,$u->list];});
t(function(){$o=new S5;$i=new S1;$i->a=1;$o->list=[$i,$i,[$i]];[$s,$u]=rt($o);return [$s,$u->list[0]===$u->list[2][0]];});
t(function(){$o=new S6;$o->o=new S6;$o->o->o=$o;[$s,$u]=rt($o);return [$s,$u->woke,$u->o->woke,$u->o->o===$u];});
t(function(){$o=new S7;$o->a=1;[$s,$u]=rt($o);return [$s,e()];});
t(function(){$o=new S8;$s=serialize($o);return [$s,e()];});
t(function(){$a=new S1;$a->a='x';$arr=[$a,$a,&$a];[$s,$u]=rt($arr);return [$s,$u[0]===$u[1]];});
t(function(){$x=[1];$a=new S1;$a->a=&$x;$b=new S1;$b->a=&$x;[$s,$u]=rt([$a,$b]);$u[0]->a[]=5;return [$s,$u[1]->a];});
t(function(){$x=[1];$a=new S2;$a->a=&$x;$b=new S2;$b->b=&$x;[$s,$u]=rt([$a,$b,&$x]);$u[2][]=5;return [$s,$u[0]->a,$u[1]->b];});
t(function(){$a=new S1;$a->a=new ArrayObject([1]);$a->b=$a->a;[$s,$u]=rt($a);return [$s,$u->a===$u->b];});
t(function(){$a=new S1;$st=new SplObjectStorage;$st[$a]=$a;$a->a=$st;[$s,$u]=rt($a);return [strlen($s)>10,$u->a->contains($u)];});
t(function(){$a=new S2;$a->a=fn()=>1;try{serialize($a);}catch(Exception $e){return $e->getMessage();}});
t(function(){$a=new S1;$a->a=1.0;$a->b=-0.0;$a->c='drop';[$s,$u]=rt($a);return [$s,$u->c];});
t(function(){$o=new S1;$x=5;$o->a=&$x;$s=serialize($o);$x=6;return [$s,serialize($o),$o->a];});
t(function(){$o=new S1;$o->a=[1,2];$o->b=$o->a;$s=serialize($o);$o->a[]=3;return [$s,$o->b,$o->a];});
t(function(){$o=new S2;$x=[1];$o->a=&$x;serialize($o);$y=$o->a;$y[]=2;return [$x,$o->a];});
t(function(){$o=new S1;$x=[1];$o->a=&$x;serialize($o);$c=clone $o;$c->a[]=2;return [$x,$o->a,(new ReflectionProperty($o,'a'))->isInitialized($o)];});
t(function(){$o=new S1;$o->a='v';$o->b=&$o->a;serialize($o);unset($o->b);$o->a='w';$z=$o->a;$z.='!';return [$o->a,var_export(serialize($o),true)];});
t(function(){$o=new S1;$o->a=1;json_encode($o);var_export($o,true);$s=serialize([$o,$o]);return [$s,json_encode($o),(array)$o];});
t(fn()=>e());

