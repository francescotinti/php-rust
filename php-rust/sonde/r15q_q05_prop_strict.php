<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

class S{function __toString(){return "str";}}
class T{public float $f=0.0; public int|float $n=0; public float|string $fs="a"; public ?float $nf=null; public self|float $sf=1.5; public string $s=""; public int $i=0; public ?int $ni=null; public bool $b=false; public array $arr=[]; public static float $sf2=0.0; public static float|string $sfs="x"; public static int $si=0;
 public readonly float $ro; public float|bool $fb=false; public int|string $is=0; public iterable $it=[]; public float|array $fa=[];
 function __construct(){ }
 function setRo($v){$this->ro=$v;return $this->ro;}}
class U extends T{public $dyn; function __set($n,$v){L("set",$n,$v);} }
function v($x){return var_export($x,true);}
t(function(){$o=new T;$o->f=5;return v($o->f);});
t(function(){$o=new T;$o->f="5";return v($o->f);});
t(function(){$o=new T;$o->f="5.5x";return v($o->f);});
t(function(){$o=new T;$o->f=true;return v($o->f);});
t(function(){$o=new T;$o->f=null;return v($o->f);});
t(function(){$o=new T;$o->n=5;return v($o->n);});
t(function(){$o=new T;$o->n="5";return v($o->n);});
t(function(){$o=new T;$o->n="5.0";return v($o->n);});
t(function(){$o=new T;$o->n="1e2";return v($o->n);});
t(function(){$o=new T;$o->n=PHP_INT_MAX;$o->n++;return v($o->n);});
t(function(){$o=new T;$o->i=PHP_INT_MAX;$o->i++;return v($o->i);});
t(function(){$o=new T;$o->fs=5;return v($o->fs);});
t(function(){$o=new T;$o->fs=true;return v($o->fs);});
t(function(){$o=new T;$o->fs=new S;return v($o->fs);});
t(function(){$o=new T;$o->fs=null;return v($o->fs);});
t(function(){$o=new T;$o->nf=5;return v($o->nf);});
t(function(){$o=new T;$o->nf=null;return v($o->nf);});
t(function(){$o=new T;$o->sf=5;return v($o->sf);});
t(function(){$o=new T;$o->sf=new T;return get_class($o->sf);});
t(function(){$o=new T;$o->sf="5";return v($o->sf);});
t(function(){$o=new T;$o->s=new S;return v($o->s);});
t(function(){$o=new T;$o->s=5;return v($o->s);});
t(function(){$o=new T;$o->s=5.0;return v($o->s);});
t(function(){$o=new T;$o->i="5";return v($o->i);});
t(function(){$o=new T;$o->i=5.0;return v($o->i);});
t(function(){$o=new T;$o->i=5.5;return v($o->i);});
t(function(){$o=new T;$o->ni=null;$o->ni="7";return v($o->ni);});
t(function(){$o=new T;$o->b=5;return v($o->b);});
t(function(){$o=new T;$o->b="";return v($o->b);});
t(function(){$o=new T;$o->arr=5;return v($o->arr);});
t(function(){T::$sf2=5;return v(T::$sf2);});
t(function(){T::$sfs=5;return v(T::$sfs);});
t(function(){T::$si="5";return v(T::$si);});
t(function(){T::$si=5.5;return v(T::$si);});
t(function(){$o=new T;return v($o->setRo(5));});
t(function(){$o=new T;$o->setRo(5);return v($o->setRo(6));});
t(function(){$o=new T;$o->fb=5;return v($o->fb);});
t(function(){$o=new T;$o->fb="x";return v($o->fb);});
t(function(){$o=new T;$o->is=5.0;return v($o->is);});
t(function(){$o=new T;$o->is=5.5;return v($o->is);});
t(function(){$o=new T;$o->is=true;return v($o->is);});
t(function(){$o=new T;$o->fa=5;return v($o->fa);});
t(function(){$o=new T;$o->f+=1;return v($o->f);});
t(function(){$o=new T;$o->f.="1";return v($o->f);});
t(function(){$o=new T;$o->fs.=1;return v($o->fs);});
t(function(){$o=new T;$o->fs=5;$o->fs++;return v($o->fs);});
t(function(){$o=new T;$o->n=5;$o->n/=2;return v($o->n);});
t(function(){$o=new T;$o->i=5;$o->i/=2;return v($o->i);});
t(function(){$o=new T;$o->nf??=5;return v($o->nf);});
t(function(){$o=new T;$p='f';$o->$p=7;return v($o->$p);});
t(function(){$o=new T;$p='fs';$o->{$p}=7;return v($o->fs);});
t(function(){$o=new T;$r=&$o->f;$r=5;return v($o->f);});
t(function(){$o=new T;$r=&$o->fs;$r=5;return v($o->fs);});
t(function(){$o=new T;$r=&$o->i;$r="x";return v($o->i);});
t(function(){$o=new T;[$o->f,$o->fs]=[1,2];return v([$o->f,$o->fs]);});
t(function(){$o=new T;foreach([3] as $o->f){}return v($o->f);});
t(function(){$o=new T;foreach([3] as $o->fs){}return v($o->fs);});
t(function(){$o=new T;unset($o->f);$o->f=3;return v($o->f);});
t(function(){$o=new U;unset($o->fs);$o->fs=3;return [lg(),isset($o->fs)];});
t(function(){$o=new U;$o->zz=3;return lg();});
t(function(){$o=new T;$c=clone $o;$c->fs=9;return v([$o->fs,$c->fs]);});
t(function(){$o=new T;$o->sf=3;$s=unserialize(serialize($o));return v($s->sf);});
t(function(){$o=new T;$o->f=4;return v(json_encode($o->f));});
t(function(){$o=new T;$f=function($v){$this->fs=$v;return $this->fs;};return v($f->call($o,5));});
t(function(){$o=new T;$o->it=5;return v($o->it);});
t(function(){$o=new T;$o->fs=[1];return v($o->fs);});
t(function(){$o=new T;(function(&$r){$r=5;})($o->fs);return v($o->fs);});
t(function(){$o=new T;(function(&$r){$r=5;})($o->f);return v($o->f);});
t(function(){$o=new T;(function(&$r){$r="q";})($o->f);return v($o->f);});
t(function(){$o=new T;$a=[&$o->fs];$a[0]=5;return v($o->fs);});
t(function(){$o=new T;settype($o->fs,"int");return v($o->fs);});
t(function(){$o=new T;$o->fs=5;settype($o->fs,"integer");return v($o->fs);});
t(function(){$o=new T;preg_match('/a/','a',$o->arr);return v($o->arr);});
t(function(){$o=new T;sscanf("5","%d",$o->fs);return v($o->fs);});
