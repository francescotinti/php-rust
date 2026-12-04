<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class P{private float|string $x="p"; protected float|string $y="py"; public float|string $z="pz";
  static function site(){return function($o,$v){$o->x=$v;return 1;};}
  static function sitey(){return function($o,$v){$o->y=$v;return 1;};}
  function gx(){return $this->x;}}
class Q{private float|string $x="q"; protected float|string $y="qy";}
class K extends P{}
class U{}
t(function(){$f=P::site();return seq('a',$f,[new P],[5,"s",6],'x');});
t(function(){$f=P::site();$g=Closure::bind($f,null,null);$r=[];$o=new P;foreach([[$f,5],[$g,6],[$f,7],[$g,8],[$g,"s"]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'x');}return implode(',',$r);});
t(function(){$f=P::site();$g=Closure::bind($f,null,U::class);$r=[];$o=new P;foreach([[$f,5],[$g,6],[$f,7],[$g,8]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'x');}return implode(',',$r);});
t(function(){$f=P::site();$g=Closure::bind($f,null,Q::class);$r=[];$o=new P;$q=new Q;foreach([[$f,$o,5],[$g,$q,6],[$g,$o,7],[$f,$q,8],[$f,$o,9]] as [$h,$ob,$v]){try{$h($ob,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($ob,'x');}return implode(',',$r);});
t(function(){$f=P::sitey();$g=Closure::bind($f,null,null);$r=[];$o=new P;foreach([[$f,5],[$g,6],[$f,7],[$g,8]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'y');}return implode(',',$r);});
t(function(){$f=P::sitey();$g=Closure::bind($f,null,Q::class);$r=[];$o=new P;foreach([[$f,5],[$g,6],[$f,7],[$g,8]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'y');}return implode(',',$r);});
t(function(){$f=P::site();$g=Closure::bind($f,null,K::class);$r=[];$o=new K;foreach([[$f,5],[$g,6],[$f,7],[$g,8]] as [$h,$v]){try{$h($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=d($o->gx());$r[]=d(count((array)$o));}return implode(',',$r);});
t(function(){$o=new K;try{$o->x=5;$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.','.d($o->gx()).','.d(count((array)$o));});
t(function(){$o=new P;$o->x=5;return d($o->gx());});
t(function(){$o=new P;$o->y=5;return g($o,'y');});
t(function(){$o=new P;$f=function($v){$this->x=$v;return $this->x;};$r=[];foreach([5,"s",6] as $v){$r[]=d($f->call($o,$v));}return implode(',',$r);});
t(function(){$f=function($v){$this->x=$v;return $this->x;};$r=[];foreach([new P,new Q,new P,new Q] as $k=>$o){try{$r[]=d($f->call($o,$k+5));}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}}return implode(',',$r);});
t(function(){$f=function($o,$v){$o->x=$v;return 1;};$r=[];$p=new P;foreach([P::class,null,P::class,Q::class,P::class] as $k=>$sc){$h=Closure::bind($f,null,$sc);try{$h($p,$k+5);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($p,'x');}return implode(',',$r);});
t(function(){$f=function($o,$v){$o->z=$v;return 1;};$r=[];$p=new P;foreach([P::class,null,Q::class] as $k=>$sc){$h=Closure::bind($f,null,$sc);try{$h($p,$k+5);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($p,'z');}return implode(',',$r);});
