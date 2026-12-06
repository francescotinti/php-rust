<?php declare(strict_types=1);
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

class A{public float $f=0.0; public int|float $n=0; public float|string $fs=''; public ?float $nf=null; public self|float $sf=1.5; public string $s=''; public int $i=0; public ?int $ni=null; public bool $b=false; public array $a=[]; public float|bool $fb=false; public readonly float $ro; public static float $sf2=0.0; public static float|string $sfs='';
 function __construct(public float $p=0.0, public float|string $ps='', float $ro=0.0){$this->ro=$ro;}
 public float $h=0.0{set(float $v){$this->h=$v*2;}}}
class St{function __toString(){return 'st';}}
t(function(){$o=new A;$o->f=5;return $o->f;});
t(function(){$o=new A;$o->n=5;return $o->n;});
t(function(){$o=new A;$o->fs=5;return $o->fs;});
t(function(){$o=new A;$o->nf=5;return $o->nf;});
t(function(){$o=new A;$o->sf=5;return $o->sf;});
t(function(){$o=new A;$o->fb=5;return $o->fb;});
t(function(){$o=new A;$o->s=5;return $o->s;});
t(function(){$o=new A;$o->s=new St;return $o->s;});
t(function(){$o=new A;$o->i=5.0;return $o->i;});
t(function(){$o=new A;$o->i='5';return $o->i;});
t(function(){$o=new A;$o->ni=null;$o->nf=null;return [$o->ni,$o->nf];});
t(function(){$o=new A;$o->f=null;return $o->f;});
t(function(){$o=new A;$o->b=1;return $o->b;});
t(function(){$o=new A;$o->a='x';return $o->a;});
t(function(){$o=new A;$o->f+=5;return $o->f;});
t(function(){$o=new A;$o->f++;return $o->f;});
t(function(){$o=new A;$o->n++;$o->n+=1.5;return $o->n;});
t(function(){$o=new A;$o->fs.='a';return $o->fs;});
t(function(){$o=new A;$o->fs=5;$o->fs.='a';return $o->fs;});
t(function(){$o=new A;$o->i+=1.5;return $o->i;});
t(function(){$o=new A;$o->i*=2;$o->i-=1;return $o->i;});
t(function(){$o=new A;$p='f';$o->$p=7;return $o->$p;});
t(function(){$o=new A;$p='fs';$o->$p=7;return $o->$p;});
t(function(){$o=new A;$r=&$o->f;$r=7;return $o->f;});
t(function(){$o=new A;$r=&$o->fs;$r=7;return $o->fs;});
t(function(){$o=new A;$r=&$o->f;$o->f=7;return [$o->f,$r];});
t(function(){$o=new A;$r=&$o->fs;$o->fs=7;return [$o->fs,$r];});
t(function(){$o=new A;$o->ro=7;return $o->ro;});
t(function(){$o=new A(ro:7);return $o->ro;});
t(function(){$o=new A(5,6);return [$o->p,$o->ps];});
t(function(){$o=new A(ps:6);$o->p=3;$o->ps=4;return [$o->p,$o->ps];});
t(function(){A::$sf2=5;return A::$sf2;});
t(function(){A::$sfs=5;return A::$sfs;});
t(function(){$o=new A;$o->h=5;return $o->h;});
t(function(){$o=new A;unset($o->f);$o->f=5;return $o->f;});
t(function(){$o=new A;unset($o->fs);$o->fs=5;return $o->fs;});
t(function(){$o=new A;[$o->f,$o->fs]=[1,2];return [$o->f,$o->fs];});
t(function(){$o=new A;foreach([3] as $o->f){}foreach([4] as $o->fs){}return [$o->f,$o->fs];});
t(function(){$o=new A;$o->f=$o->fs=9;return [$o->f,$o->fs];});
t(function(){$o=new A;$c=clone $o;$c->fs=2;$o->f=3;return [$o->f,$o->fs,$c->fs];});
t(function(){$o=new A;$o->fs=PHP_INT_MAX;return $o->fs;});
t(function(){$o=new A;$o->f=true;return $o->f;});
