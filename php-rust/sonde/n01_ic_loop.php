<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class X{public float|string $p="x"; public A|float|null $af=null; public float|bool $fb=false; public int $i=1; public ?float $nf=null; public float|string $u;
  function setP($v){$this->p=$v;return $this->p;} }
class Y{public string $p="y"; public int|string $af=0;}
class XS extends X{public float|string $p="xs";}
class XH{public float|string $p="h"{set(float|string $value){$this->p=is_float($value)?$value*2:$value."!";}}}
class P1{private float|string $p="priv"; function setP($v){$this->p=$v;return $this->p;}}
final class RC{function __construct(public readonly float|string $p){}}
class XM{public float|string $p="m"; public array $log=[]; function __set($n,$v){$this->log[]=[$n,$v];}}
function wp($o,$v){$o->p=$v;return $o->p;}
function waf($o,$v){$o->af=$v;return $o->af;}
function wfb($o,$v){$o->fb=$v;return $o->fb;}
function wi($o,$v){$o->i=$v;return $o->i;}
function wnf($o,$v){$o->nf=$v;return $o->nf;}
function wu($o,$v){$o->u=$v;return $o->u;}
function wp2($o,$v){$o->p=$v;return $o->p;}
function wp3($o,$v){$o->p=$v;return $o->p;}
function wp4($o,$v){$o->p=$v;return $o->p;}
function wp5($o,$v){$o->p=$v;return $o->p;}
function wp6($o,$v){$o->p=$v;return $o->p;}
function wp7($o,$v){$o->p=$v;return $o->p;}
function wp8($o,$v){$o->p=$v;return $o->p;}
t(fn()=>seq('a','wp',[new X],[5,"s",6,true,null,7,7.5,PHP_INT_MAX,8]));
t(fn()=>seq('b','wp2',[new X,new Y],[5,5,6,6,"a","b",7,7]));
t(fn()=>seq('c','wp3',[new X,new stdClass,new Y,new X],[5,5,5,5,6,6,6,6]));
t(fn()=>seq('d','wp4',[new X,new XS,new X,new XS],[5,5,6,6,7,7,"s","s"]));
t(fn()=>seq('e','wp5',[new X,new XH,new X,new XH],[5,5,6,6,"s","s",7,7]));
t(fn()=>seq('f','wp6',[new X,new P1,new X,new P1],[5,5,6,6]));
t(fn()=>seq('g','wp7',[new X,new RC("r"),new X,new RC(1.5)],[5,5,6,6,7,7]));
t(fn()=>seq('h','wp8',[new X,new XM],[5,5,6,6]));
t(fn()=>seq('i','waf',[new X],[5,new A,null,"s",6,true,7],'af'));
t(fn()=>seq('j','waf',[new X,new Y],[5,5,"s","s",6,6],'af'));
t(fn()=>seq('k','wfb',[new X],[5,true,"s",0,6],'fb'));
t(fn()=>seq('l','wi',[new X],[5,5.0,"5",6],'i'));
t(fn()=>seq('m','wnf',[new X],[5,null,"s",6],'nf'));
t(fn()=>seq('n','wu',[new X,new X,new X],[5,"s",6,7,true,8],'u'));
t(function(){$o=new X;$r=[];for($k=0;$k<6;$k++){try{$r[]=d($o->setP($k%2?$k:"s$k"));}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r);});
t(function(){$a=[new X,new XS,new X,new XS,new X];$r=[];foreach($a as $k=>$o){try{$r[]=d($o->setP($k+1));}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'p');}return implode(',',$r);});
t(function(){$a=[new P1,new P1,new P1];$r=[];foreach($a as $k=>$o){try{$r[]=d($o->setP($k?5:"s"));}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'p');}return implode(',',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){unset($o->p);}try{wp($o,$v);}catch(\Throwable $e){$r[]=get_class($e);}$r[]=g($o,'p');}return implode(',',$r);});
t(function(){$o=new XM;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){unset($o->p);}try{wp8($o,$v);}catch(\Throwable $e){$r[]=get_class($e);}$r[]=g($o,'p');}return implode(',',$r).'|'.d($o->log);});
