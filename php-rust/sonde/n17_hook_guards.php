<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class H1{public private(set) float|string $z="z"{set{$this->z=$value;}} function in($v){$this->z=$v;return $this->z;}}
class H2{public protected(set) float|string $z="z"{set(float|string $value){$this->z=$value;}}}
class H3{private float|string $z="z"{set{$this->z=$value;}} function g(){return $this->z;}}
class H4{protected float|string $z="z"{set{$this->z=$value;}} function g(){return $this->z;}}
class H5{public private(set) float|string $z="z"{get=>$this->z;}}
class H6{public private(set) A|float|null $z=null{set{$this->z=$value;}}}
class Hf{public float|string $f="f"{set{ $this->f="never"; throw new RuntimeException("no"); }}}
class Hg{public float|string $f="f"{set{ if($value==="boom"){throw new RuntimeException("no");} $this->f=is_float($value)?$value+0.5:$value."!"; }}}
function wz($o,$v){$o->z=$v;return 1;}
function e(callable $f){try{$f();return 'ok';}catch(\Throwable $e){return get_class($e).':'.$e->getMessage();}}
t(function(){$o=new H1;return e(function() use($o){$o->z=5;}).d($o->z);});
t(function(){$o=new H1;return e(function() use($o){$o->z="s";}).d($o->z);});
t(function(){$o=new H1;return d($o->in(5));});
t(function(){$o=new H2;return e(function() use($o){$o->z=5;}).d($o->z);});
t(function(){$o=new H3;return e(function() use($o){$o->z=5;}).d($o->g());});
t(function(){$o=new H4;return e(function() use($o){$o->z=5;}).d($o->g());});
t(function(){$o=new H5;return e(function() use($o){$o->z=5;}).d($o->z);});
t(function(){$o=new H6;return e(function() use($o){$o->z=5;}).d($o->z);});
t(function(){$w=new stdClass;$w->o=new H1;return e(function() use($w){$w->o->z=5;}).d($w->o->z);});
t(function(){$w=[new H2];return e(function() use(&$w){$w[0]->z=5;}).d($w[0]->z);});
t(function(){$o=new H1;$n='z';return e(function() use($o,$n){$o->$n=5;}).d($o->z);});
t(function(){$o=new H3;$n='z';return e(function() use($o,$n){$o->$n=5;}).d($o->g());});
t(fn()=>seq('a','wz',[new H1,new H2,new H6],[5,5,5,6,6,6],'z'));
t(function(){$o=new Hf;$a=e(function() use($o){$o->f="x";});$b=e(function() use($o){$o->f=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$a=e(function() use($o){$o->f=5;});$b=e(function() use($o){$o->f=6;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hg;$a=e(function() use($o){$o->f="boom";});$b=e(function() use($o){$o->f=5;});$c=e(function() use($o){$o->f="s";});return "$a|$b|$c|".d($o->f);});
t(function(){$o=new Hg;$a=e(function() use($o){$o->f="boom";});$w=new stdClass;$w->o=$o;$b=e(function() use($w){$w->o->f=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hg;$o->f=5;$o->f=6;return d($o->f);});
