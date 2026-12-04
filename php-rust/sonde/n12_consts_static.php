<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class Cn{public float|string $d=5; public A|float|null $af=7; public static float|string $sp="s"; public static A|float|null $saf=null; public static float|string $sd=5;
  static function ss($v){static::$sp=$v;return self::$sp;}}
class Cc{const float|string X=5; const A|float|null Y=6; const float Z=7; const float|bool W=8;}
interface Ic{const float|string K=5;}
enum En{case A; const float|string K=5; const float F=1;}
function ws($v){Cn::$sp=$v;return Cn::$sp;}
t(function(){$o=new Cn;return d($o->d,$o->af);});
t(fn()=>d(Cn::$sd));
t(function(){$r=[];foreach([5,"s",6,true] as $v){try{$r[]=d(ws($v));}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r).d(Cn::$sp);});
t(function(){$r=[];foreach([5,"s",6] as $v){try{$r[]=d(Cn::ss($v));}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r).d(Cn::$sp);});
t(function(){Cn::$saf=5;return d(Cn::$saf);});
t(function(){Cn::$sp="a";$r=&Cn::$sp;try{$r=5;$x='ok';}catch(\Throwable $e){$x=get_class($e);}return $x.d(Cn::$sp);});
t(function(){Cn::$sp="a";try{Cn::$sp++;$x='ok';}catch(\Throwable $e){$x=get_class($e);}return $x.d(Cn::$sp);});
t(function(){Cn::$sp="5";try{Cn::$sp+=1;$x='ok';}catch(\Throwable $e){$x=get_class($e);}return $x.d(Cn::$sp);});
t(function(){$o=new Cn;$o->d="5";try{$o->d+=1;$x='ok';}catch(\Throwable $e){$x=get_class($e);}return $x.d($o->d);});
t(function(){$o=new Cn;$o->d="5";try{$o->d++;$x='ok';}catch(\Throwable $e){$x=get_class($e);}return $x.d($o->d);});
t(function(){$o=new Cn;$o->d=1.5;try{$o->d*=2;$x='ok';}catch(\Throwable $e){$x=get_class($e);}try{$o->d=intdiv(7,2);$x.='ok';}catch(\Throwable $e){$x.=get_class($e);}return $x.d($o->d);});
t(fn()=>d(Cc::Z));
t(fn()=>d(Cc::X));
t(fn()=>d(Cc::Y));
t(fn()=>d(Cc::W));
t(fn()=>d(Ic::K));
t(fn()=>d(En::K,En::F));
t(fn()=>d((new ReflectionClassConstant('Cc','X'))->getValue(),constant('Cc::Y')));
