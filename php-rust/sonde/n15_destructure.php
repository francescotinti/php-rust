<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class V{public float|string $p="p"; public float|string $q="q"; public string $s="s"; public A|float|null $af=null; public ?V $o=null; public float|string $u; public int $i=1;}
function st($o){return d($o->p,$o->q,$o->s,$o->af,$o->i);}
t(function(){$o=new V;[$o->p]=[5];return st($o);});
t(function(){$o=new V;['a'=>$o->p,'b'=>$o->af]=['a'=>5,'b'=>6];return st($o);});
t(function(){$o=new V;foreach([5,6,7] as $o->p){}return st($o);});
t(function(){$o=new V;foreach([5=>6] as $o->p=>$o->q){}return st($o);});
t(function(){$o=new V;$o->u??=5;$o->af??=6;return d($o->u,$o->af);});
t(function(){$o=new V;$a=$o->p=5;$b=($o->af=6);return d($a,$b).st($o);});
t(function(){$o=new V;$o->p=$o->q=5;return st($o);});
t(function(){$o=new V;try{[$o->p,$o->s]=[5,5];$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($o);});
t(function(){$o=new V;try{[$o->s,$o->p]=[5,5];$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($o);});
t(function(){$o=new V;$x=5;$o->p=$x++;$o->q=++$x;return st($o).d($x);});
t(function(){$o=new V;$o->p=5.0;$o->q=7;[$o->p,$o->q]=[$o->q,$o->p];return st($o);});
t(function(){$o=new V;$o->o=new V;[$o->o->p,[$o->o->q]]=[5,[6]];return st($o->o);});
t(function(){$o=new V;$o->o=new V;foreach([5,6] as $o->o->p){}return st($o->o);});
t(function(){$o=new V;$r=[];for($k=0;$k<4;$k++){try{[$o->p,$o->i]=[$k,$k%2?"x":$k];$r[]='ok';}catch(\Throwable $e){$r[]='TE';}$r[]=d($o->p,$o->i);}return implode(',',$r);});
t(function(){$o=new V;$a=[5];try{[$o->p]=$a;$b=[&$o->q];$b[0]=6;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($o);});
t(function(){$o=new V;$i=5;$o->p=$i;$o->p=$i+1;$o->p=-$i;$o->p=$i<=>3;$o->af=strlen("abc");return st($o);});
t(function(){$o=new V;$o->p=PHP_INT_MAX;$o->q=PHP_INT_MIN;$o->af=0;return st($o).d($o->p===(float)PHP_INT_MAX);});
t(function(){$o=new V;$o->p=true?5:"s";$o->q=null??6;$o->af=match(true){default=>7};return st($o);});
t(function(){$o=new V;extract(['z'=>5]);$o->p=$z;$c=compact('z');$o->q=$c['z'];$o->af=(int)"8";return st($o).d($z,$c);});
t(function(){$o=new V;$k=5;$o->p=$k;$o->q=$k;return d($k).st($o);});
