<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class S{public float|string $fs="a"; public int $i=1; public string $s="s"; public readonly float|string $ro; public private(set) float|string $ps="p";
 public static float|string $st="t"; public float|string $hk="h"{set{$this->hk=$value;}} function __construct(){$this->ro="r";}}
function all($o){return d($o->fs,$o->i,$o->s,$o->ro,$o->ps,$o->hk,S::$st);}
function te($f){try{$f();return "noerr";}catch(Throwable $e){return get_class($e);}}
t(function(){$o=new S;$a=te(function()use($o){$o->fs++;});$b=te(function()use($o){$o->s=5;});return "$a,$b|".all($o);});
t(function(){$o=new S;$o->fs=1.5;$a=te(function()use($o){$o->fs+=1;});$b=te(function()use($o){$o->i="x";});return "$a,$b|".all($o);});
t(function(){$o=new S;$a=te(function(){S::$st=5;});$b=te(function()use($o){$o->s=6;});$c=te(function()use($o){$o->i=1.5;});S::$st="t";return "$a,$b,$c|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$o->hk=5;});$b=te(function()use($o){$o->s=6;});$c=te(function()use($o){$o->ro=7;});return "$a,$b,$c|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$o->ps=5;});$b=te(function()use($o){$o->i="5";});return "$a,$b|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$o->ro=5;});$b=te(function()use($o){$o->s=5;});$c=te(function()use($o){$o->fs=[];});return "$a,$b,$c|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){(new ReflectionProperty(S::class,'fs'))->setValue($o,5);});$b=te(function()use($o){$o->s=5;});return "$a,$b|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$r=&$o->fs;$r=5;});$b=te(function()use($o){$o->s=5;});return "$a,$b|".d($o->fs,$o->s);});
t(function(){$o=new S;$a=te(function()use($o){$o->fs=&$o->i;});$b=te(function()use($o){$o->s=5;});return "$a,$b|".d($o->fs,$o->i,$o->s);});
t(function(){$o=new S;$a=te(function()use($o){unserialize('O:1:"S":1:{s:2:"fs";i:5;}');});$b=te(function()use($o){$o->s=5;});$c=te(function()use($o){$o->i=null;});return "$a,$b,$c|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$o->fs=5;});$b=te(function()use($o){$o->s=5;});$c=te(function()use($o){$o->i=5.0;});return "$a,$b,$c|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$o->fs=null;});$b=te(function()use($o){$o->fs=true;});$c=te(function()use($o){$o->fs=new stdClass;});$e=te(function()use($o){$o->fs=5;});return "$a,$b,$c,$e|".all($o);});
t(function(){$o=new S;$r=[];for($i=0;$i<4;$i++){$r[]=te(function()use($o,$i){$o->fs=[5,"x",null,7][$i];});$r[]=d($o->fs);}return implode(",",$r);});
t(function(){$o=new S;$r=[];foreach(['fs','s','i','ro','ps','hk','fs'] as $n){$r[]=te(function()use($o,$n){$o->$n=5;});}return implode(",",$r)."|".all($o);});
t(function(){$o=new S;$w=new stdClass;$w->o=$o;$r=[];foreach(['fs','s','i','ro','ps','hk','fs'] as $n){$r[]=te(function()use($w,$n){$w->o->$n=5;});}return implode(",",$r)."|".all($o);});
t(function(){$o=new S;$c=te(function()use($o){$x=clone($o,['fs'=>5,'s'=>5]);});return "$c|".all($o);});
t(function(){$o=new S;try{$x=clone($o,['fs'=>5]);}catch(TypeError $e){return "TE";}return d($x->fs,$o->fs);});
t(function(){$o=new S;$a=te(function()use($o){foreach([5] as $o->s){}});$b=te(function()use($o){[$o->i]=["q"];});return "$a,$b|".all($o);});
t(function(){$o=new S;$a=te(function()use($o){$o->fs.=5;});$b=te(function()use($o){$o->fs=5;$o->fs.=5;});return "$a,$b|".all($o);});
t(function(){$o=new S;$o->fs=5;$a=te(function()use($o){$o->fs++;});$b=te(function()use($o){$o->fs--;$o->fs*=2;});return "$a,$b|".all($o);});
