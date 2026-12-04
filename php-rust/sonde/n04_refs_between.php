<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class X{public float|string $p="x"; public string $s="s"; public int $i=1; public float|string $q="q"; public A|float|null $af=null; public ?A $a=null; public mixed $m=null;}
function wp($o,$v){$o->p=$v;return 1;}
function waf($o,$v){$o->af=$v;return 1;}
function st($o){return d($o->p,$o->s,$o->i,$o->q,$o->af);}
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$ref=&$o->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$o->s=&$o->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==1){$o->q="a";$o->p="a";$o->q=&$o->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$a=[$o];$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$a[0]->s=&$a[0]->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$ref=&$o->p;unset($ref);}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$f=function() use(&$o){};$g=function(&$z){};$g($o->p);}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$arr=[&$o->p];}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){foreach($o as $kk=>&$vv){}unset($vv);}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$u=unserialize('O:1:"X":2:{s:1:"p";s:1:"a";s:1:"s";R:2;}');$r=[];foreach([$o,$u,$o,$u] as $k=>$ob){try{wp($ob,$k+5);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($ob);}return implode(' ; ',$r);});
t(function(){$o=new X;$o2=new X;$o2->s=&$o2->p;$r=[];foreach([$o,$o2,$o,$o2] as $k=>$ob){try{wp($ob,$k+5);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($ob);}return implode(' ; ',$r);});
t(function(){$o=new X;$c=null;$r=[];foreach([5,6,7] as $k=>$v){if($k==1){$o->s=&$o->p;$c=clone $o;}try{wp($c??$o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($c??$o);}return implode(' ; ',$r);});
t(function(){$o=new X;$o->a=new A;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$o->a=&$o->af;}try{waf($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=d($o->af,$o->a);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$o->m=&$o->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o).d($o->m);}return implode(' ; ',$r);});
t(function(){$o=new X;static $sv;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$sv=&$o->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$r=[];foreach([5,6,7,8] as $k=>$v){if($k==2){$GLOBALS['gr']=&$o->p;}try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}unset($GLOBALS['gr']);return implode(' ; ',$r);});
t(function(){$o=new X;$o->p="a";$w=new X;$w->s=&$o->p;$r=[];foreach([5,6] as $v){try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o).'|'.d($w->s);}return implode(' ; ',$r);});
t(function(){$o=new X;$o->p="a";$w=new X;$w->s=&$o->p;unset($w);$r=[];foreach([5,6] as $v){try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=new X;$x=["a"];$o->p=&$x[0];$r=[];foreach([5,6] as $v){try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o).d($x);}return implode(' ; ',$r);});
