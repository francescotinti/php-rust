<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class Hf{public float|string $f="f"{set{ $this->f="never"; throw new RuntimeException("no"); }} public A|float|null $g=null{set{ $this->g=null; throw new LogicException("lg"); }}}
function e(callable $f){try{$f();return 'ok';}catch(\Throwable $e){return get_class($e).':'.$e->getMessage();}}
t(function(){$o=new Hf;$n='f';$a=e(function() use($o,$n){$o->$n="x";});$b=e(function() use($o){$o->f=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$n='f';$a=e(function() use($o,$n){$o->$n=4;});$b=e(function() use($o){$o->f=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$w=new stdClass;$w->o=$o;$a=e(function() use($w){$w->o->f="x";});$b=e(function() use($o){$o->f=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$w=[$o];$a=e(function() use($w){$w[0]->g=null;});$b=e(function() use($o){$o->g=5;});return "$a|$b|".d($o->g);});
t(function(){$o=new Hf;$a=e(function() use($o){$o->f="x";});$b=e(function() use($o){$o->f=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$n='f';$a=e(function() use($o,$n){$o->$n="x";});$b=e(function() use($o,$n){$o->$n=5;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$n='f';$a=e(function() use($o,$n){$o->$n="x";});$b=e(function() use($o){$o->f="y";});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$n='f';$a=e(function() use($o,$n){$o->$n="x";});$b=e(function() use($o){$o->f=true;});return "$a|$b|".d($o->f);});
t(function(){$o=new Hf;$n='g';$a=e(function() use($o,$n){$o->$n=null;});$r=[];foreach([5,null,6] as $v){$r[]=e(function() use($o,$v){$o->g=$v;}).d($o->g);}return "$a|".implode(',',$r);});
t(function(){$o=new Hf;$b=e(function() use($o){$o->f=5;});return "$b|".d($o->f);});
t(function(){$o=new Hf;$n='f';$a=e(function() use($o,$n){$o->$n="x";});$c=new Hf;$b=e(function() use($c){$c->f=5;});return "$a|$b|".d($c->f);});
t(function(){$o=new Hf;$b=e(function() use($o){$o->f=5;});return "$b|".d($o->f);});
