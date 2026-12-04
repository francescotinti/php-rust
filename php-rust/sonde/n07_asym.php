<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class Asy{public private(set) float|string $a="a"; public protected(set) float|string $b="b"; private(set) A|float|null $c=null; public float|string $pl="pl";
  function sa($v){$this->a=$v;return $this->a;} function sb($v){$this->b=$v;return $this->b;} function sc($v){$this->c=$v;return $this->c;}
  function other(Asy $o,$v){$o->a=$v;return $o->a;}
  static function site(){return function($o,$v){$o->a=$v;return 1;};} static function siteb(){return function($o,$v){$o->b=$v;return 1;};}}
class AsK extends Asy{function kb($v){$this->b=$v;return $this->b;} function ka($v){$this->a=$v;return 1;}}
class X{public float|string $a="xa"; public float|string $b="xb";}
function wa($o,$v){$o->a=$v;return 1;}
function wb($o,$v){$o->b=$v;return 1;}
t(function(){$o=new Asy;return d($o->sa(5),$o->sb(6),$o->sc(7));});
t(function(){$o=new Asy;$r=[];foreach([5,"s",6] as $v){$r[]=d($o->sa($v));}return implode(',',$r);});
t(function(){$o=new Asy;$p=new Asy;return d($o->other($p,5),$p->a);});
t(fn()=>seq('a','wa',[new X,new Asy],[5,5,6,6,"s","s"],'a'));
t(fn()=>seq('b','wb',[new Asy,new X],[5,5,6,6],'b'));
t(function(){$o=new Asy;$o->a=5;return d($o->a);});
t(function(){$o=new Asy;$o->b=5;return d($o->b);});
t(function(){$o=new Asy;$o->c=5;return 1;});
t(function(){$o=new AsK;try{$o->ka(5);$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.d($o->a);});
t(function(){$o=new AsK;try{$r=d($o->kb(5));}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.d($o->b);});
t(function(){$f=Asy::site();$g=Closure::bind($f,null,null);$k=Closure::bind($f,null,AsK::class);$o=new Asy;$r=[];foreach([[$f,5],[$g,6],[$k,7],[$f,8],[$g,9],[$g,"s"]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=d($o->a);}return implode(',',$r);});
t(function(){$f=Asy::siteb();$g=Closure::bind($f,null,null);$k=Closure::bind($f,null,AsK::class);$o=new Asy;$r=[];foreach([[$f,5],[$g,6],[$k,7],[$f,8],[$g,9]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=d($o->b);}return implode(',',$r);});
t(function(){$f=function($o,$v){$o->a=$v;};$r=[];$o=new Asy;foreach([null,Asy::class,null,X::class,Asy::class] as $k=>$sc){$h=Closure::bind($f,null,$sc);try{$h($o,$k+5);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=d($o->a);}return implode(',',$r);});
t(function(){$w=new stdClass;$w->o=new Asy;try{$w->o->a=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($w->o->a);});
t(function(){$w=new stdClass;$w->o=new Asy;try{$w->o->pl=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($w->o->pl);});
t(function(){$w=[new Asy];try{$w[0]->b=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($w[0]->b);});
t(function(){$o=new Asy;$n='a';try{$o->$n=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($o->a);});
t(function(){$o=new Asy;try{$r=&$o->a;$r=5;$x='ok';}catch(\Throwable $e){$x=get_class($e).':'.$e->getMessage();}return $x.d($o->a);});
