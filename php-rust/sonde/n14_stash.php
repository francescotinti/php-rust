<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class S{public float|string $fs="5"; public string $s="s"; public int $i=1; public ?string $ns=null; public A|float|null $af=null; public float|string $u; public bool $b=false; public array $arr=[];
  public string $hk="h"{set(string $value){$this->hk=$value;}}}
function ws($o,$v){$o->s=$v;return 1;}
function st($o){return d($o->fs,$o->s,$o->i,$o->ns,$o->af,$o->b);}
t(function(){$o=new S;try{$o->fs+=0;}catch(\Throwable $e){}try{$o->s=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($o);});
t(function(){$o=new S;try{$o->fs++;}catch(\Throwable $e){}try{$o->i="x";$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($o);});
t(function(){$o=new S;$n='fs';$a=new ArrayObject([$o]);try{$a[0]->fs=5;}catch(\Throwable $e){}try{$o->s=6;$r='ok';}catch(\Throwable $e){$r=get_class($e);}try{$o->ns=7;$r.='ok';}catch(\Throwable $e){$r.=get_class($e);}return $r.st($o);});
t(function(){$o=new S;$r=&$o->fs;try{$o->fs=5;}catch(\Throwable $e){}unset($r);$x='';foreach(['s','i','ns','b','arr','hk'] as $pn){try{$o->$pn=($pn=='i'?"z":5);$x.='ok,';}catch(\Throwable $e){$x.='TE,';}}return $x.st($o).d($o->arr,$o->hk);});
t(function(){$o=new S;$r=&$o->fs;try{$o->fs=5;}catch(\Throwable $e){}$x='';try{$o->s=5;$x.='ok';}catch(\Throwable $e){$x.='TE';}try{$o->b=5;$x.='ok';}catch(\Throwable $e){$x.='TE';}try{$o->arr=5;$x.='ok';}catch(\Throwable $e){$x.='TE';}try{$o->hk=5;$x.='ok';}catch(\Throwable $e){$x.='TE';}return $x.st($o).d($o->arr,$o->hk);});
t(function(){$o=new S;$o2=new S;$r=&$o->fs;$x='';for($k=0;$k<4;$k++){try{$o->fs=5;}catch(\Throwable $e){}try{ws($o2,$k%2?"a":5);$x.='ok';}catch(\Throwable $e){$x.='TE';}}return $x.st($o2);});
t(function(){$o=new S;$r=&$o->fs;try{$o->fs=5;}catch(\Throwable $e){}$w=new stdClass;$w->o=new S;try{$w->o->s=5;$x='ok';}catch(\Throwable $e){$x='TE';}try{$w->o->i="a";$x.='ok';}catch(\Throwable $e){$x.='TE';}return $x.st($w->o);});
t(function(){$o=new S;$r=&$o->fs;try{$o->fs=5;}catch(\Throwable $e){}try{$o->u=true;$x='ok';}catch(\Throwable $e){$x='TE';}try{$o->af="s";$x.='ok';}catch(\Throwable $e){$x.='TE';}return $x.st($o);});
t(function(){$o=new S;$rp=new ReflectionProperty('S','fs');$r=&$o->fs;try{$rp->setValue($o,5);}catch(\Throwable $e){}try{$o->s=5;$x='ok';}catch(\Throwable $e){$x='TE';}return $x.st($o);});
t(function(){$o=new S;try{S2::$x=5;}catch(\Throwable $e){}try{$o->s=5;$x='ok';}catch(\Throwable $e){$x='TE';}return $x.st($o);});
t(function(){$o=new S;$r=&$o->fs;set_error_handler(function() use($o){try{$o->fs=5;}catch(\Throwable $e){}return true;});$x='';try{$o->s=$undef1;$x.='ok';}catch(\Throwable $e){$x.='TE';}try{$o->i=$undef2;$x.='ok';}catch(\Throwable $e){$x.='TE';}restore_error_handler();return $x.st($o);});
t(function(){$o=new S;$r=&$o->fs;$x='';try{$o->s=(function() use($o){try{$o->fs=5;}catch(\Throwable $e){}return 7;})();$x.='ok';}catch(\Throwable $e){$x.='TE';}return $x.st($o);});
t(function(){$o=new S;$x='';try{$o->i=5.5;$x.='ok';}catch(\Throwable $e){$x.='TE';}try{$o->i=5.0;$x.='ok';}catch(\Throwable $e){$x.='TE';}try{$o->b=1;$x.='ok';}catch(\Throwable $e){$x.='TE';}return $x.st($o);});
