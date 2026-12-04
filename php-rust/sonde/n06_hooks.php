<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class Hk{
 public float|string $a="a"{set(float|string $value){$this->a=$value;}}
 public float|string $b="b"{set(int|float|string $value){$this->b=$value;}}
 public float|string $e="e"{set{ $this->e=$value; }}
 public float|string $f="f"{set{ $this->f="never"; throw new RuntimeException("no"); }}
 public float|string $g="g"{set => $value;}
 public float|string $h="h"{get=>$this->h;}
 public float|string $v{get=>5;}
 public float|string $w{set{ $this->a=$value; }}
 public mixed $m{set(mixed $value){$this->h=$value;}}
 public int|float|string $t{set(int|float|string $value){$this->h=$value;}}
 public private(set) float|string $z="z"{set{$this->z=$value;}}
 public A|float|null $af=null{set(A|float|null $value){$this->af=$value;} get=>$this->af;}
 function inz($v){$this->z=$v;return $this->z;}
}
class Pl{public float|string $a="pa"; public float|string $h="ph";}
function wa($o,$v){$o->a=$v;return 1;}
function wh($o,$v){$o->h=$v;return 1;}
foreach(['a','b','e','f','g','h','w','m','t','z','af','v'] as $pn){
  t(function() use($pn){$o=new Hk;try{$o->$pn=5;$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $pn.' '.$r.' '.d($o->a,$o->b,$o->e,$o->f,$o->g,$o->h,$o->z,$o->af);});
}
t(function(){$o=new Hk;$o->a=5;return d($o->a);});
t(function(){$o=new Hk;$o->b=5;return d($o->b);});
t(function(){$o=new Hk;$o->e=5;return d($o->e);});
t(function(){$o=new Hk;try{$o->f=5;}catch(RuntimeException $e){return 'rt '.d($o->f);}return d($o->f);});
t(function(){$o=new Hk;$o->g=5;return d($o->g);});
t(function(){$o=new Hk;$o->h=5;return d($o->h);});
t(function(){$o=new Hk;$o->w=5;return d($o->a);});
t(function(){$o=new Hk;$o->m=5;return d($o->h);});
t(function(){$o=new Hk;$o->t=5;return d($o->h);});
t(function(){$o=new Hk;return d($o->v);});
t(function(){$o=new Hk;$o->z=5;return d($o->z);});
t(function(){$o=new Hk;return d($o->inz(5));});
t(function(){$o=new Hk;$o->af=5;return d($o->af);});
t(function(){$w=new stdClass;$w->o=new Hk;$r=[];foreach(['a','b','e','g','h','w','m','t','af'] as $pn){try{$w->o->$pn=5;$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r).' '.d($w->o->a,$w->o->b,$w->o->e,$w->o->g,$w->o->h,$w->o->af);});
t(function(){$w=[new Hk];$w[0]->a=5;$w[0]->h=6;$w[0]->g=7;return d($w[0]->a,$w[0]->h,$w[0]->g);});
t(fn()=>seq('a','wa',[new Pl,new Hk],[5,5,6,6,"s","s",7,7],'a'));
t(fn()=>seq('h','wh',[new Hk,new Pl],[5,5,6,6,"s","s",7,7],'h'));
t(function(){$o=new Hk;$r=&$o->h;try{$o->h=5;$x='ok';}catch(\Throwable $e){$x=get_class($e);}return $x.d($o->h);});
