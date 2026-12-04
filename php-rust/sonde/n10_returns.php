<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class RB{public int $i=1; public float|string $fs="a"; public ?int $ni=2; public float|string $h{get=>5;} public A|float|null $h2{get{return 6;}}
  function &ri(): float|string {return $this->i;}
  function &rf(): float {return $this->i;}
  function &rs(): float|string {return $this->fs;}
  function vi(): float|string {return $this->i;}
  function vn(): A|float|null {return $this->ni;}
  function __get($n): float|string {return 5;}
  function __invoke(): float|string {return 7;}
  static function st(): static|float {return 5;}
  function sf(): self|float {return 5;}
}
function r1(): float|string {return 5;}
function r2(): A|float|null {return 5;}
function r3(): float|bool {return 5;}
function r4(): ?float {return 5;}
function r5(): float|false {return 5;}
function r6(): float|null {return 5;}
function &r7(): float|string {static $x=5; return $x;}
function r8(): float|string {try{return 5;}finally{}}
function r9(): float|array {return 5;}
function r10($v): float|string {return $v;}
function g1(): Generator {$x=yield 1; return $x;}
function &r11(array &$a): float|string {return $a[0];}
t(fn()=>d(r1(),r2(),r3(),r4()));
t(fn()=>d(r5()));
t(fn()=>d(r6()));
t(function(){$a=r7();$b=&r7();return d($a,$b);});
t(fn()=>d(r8(),r9()));
t(function(){$r=[];foreach([5,"s",6,true,7] as $v){try{$r[]=d(r10($v));}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r);});
t(function(){$o=new RB;try{$x=$o->ri();$r=d($x);}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.' '.d($o->i);});
t(function(){$o=new RB;try{$x=&$o->ri();$r=d($x);}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.' '.d($o->i);});
t(function(){$o=new RB;try{$x=&$o->ri();$x=9;$r=d($x);}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.' '.d($o->i);});
t(function(){$o=new RB;try{$x=$o->rf();$r=d($x);}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.' '.d($o->i);});
t(function(){$o=new RB;try{$x=&$o->rf();$r=d($x);}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.' '.d($o->i);});
t(function(){$o=new RB;$x=&$o->rs();try{$x=5;$r=d($x);}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.' '.d($o->fs);});
t(function(){$o=new RB;$r=[];for($k=0;$k<3;$k++){try{$r[]=d($o->ri());}catch(\Throwable $e){$r[]=get_class($e);}$r[]=d($o->i);}return implode(',',$r);});
t(function(){$o=new RB;return d($o->vi(),$o->i,$o->vn(),$o->ni);});
t(function(){$o=new RB;return d($o->nope,$o(),RB::st(),$o->sf());});
t(function(){$o=new RB;return d($o->h);});
t(function(){$o=new RB;return d($o->h2);});
t(function(){$f=fn(): float|string=>5;$g=function(): A|float|null {return 6;};$h=static fn(int $x): float|bool=>$x;return d($f(),$g(),$h(7));});
t(function(){return d(array_map(fn($x): float|string=>$x,[5,"s",6]));});
t(function(){$a=[3,1,2];usort($a,fn($x,$y): float|int=>$x<=>$y);return d($a);});
t(function(){$a=[5];try{$x=&r11($a);$r=d($x);}catch(\Throwable $e){$r=get_class($e);}return $r.d($a);});
t(function(){$g=g1();$g->current();$g->send(5);return d($g->getReturn());});
t(function(){$o=new RB;$a=[$o];try{$x=&$a[0]->ri();$r='ok'.d($x);}catch(\Throwable $e){$r=get_class($e);}return $r.' '.d($o->i);});
