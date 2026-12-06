<?php declare(strict_types=1);
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
class P{public float $f=0.0; public int|float $u=0; public float|string $fs=''; public ?float $nf=null; public string $s=''; public static float $sf=0.0; public readonly float $ro; function __construct(public float|string $pp=1){} function setRo($v){$this->ro=$v;return $this->ro;}}
class S{function __toString(){return 'S';}}
function w($n,$v){$p=new P;$p->$n=$v;return var_export($p->$n,true);}
t(fn()=>w('f',1));
t(fn()=>w('u',1));
t(fn()=>w('fs',1));
t(fn()=>w('nf',1));
t(fn()=>w('nf',null));
t(fn()=>w('f',null));
t(fn()=>w('s',new S));
t(fn()=>w('s',1));
t(fn()=>w('f','1'));
t(fn()=>w('fs',true));
t(fn()=>(function(){$p=new P;$p->f=5;$p->f++;return var_export($p->f,true);})());
t(fn()=>(function(){$p=new P;$p->fs=5;$p->fs.='x';return var_export($p->fs,true);})());
t(fn()=>(function(){$p=new P;$r=&$p->fs;$r=5;return var_export($p->fs,true);})());
t(fn()=>(function(){P::$sf=5;return var_export(P::$sf,true);})());
t(fn()=>(function(){$p=new P;return var_export($p->setRo(5),true);})());
t(fn()=>var_export((new P(5))->pp,true));
t(fn()=>var_export((new P(...['pp'=>5]))->pp,true));
t(fn()=>var_export((new P)->pp,true));
t(fn()=>(function(){$p=new P;$p->f+=1;return var_export($p->f,true);})());
t(fn()=>(function(){$p=new P;$p->u+=1;return var_export($p->u,true);})());
t(fn()=>(function(){$p=new P;$p->nf=3;$p->nf*=2;return var_export($p->nf,true);})());
t(fn()=>(function(){$p=new P;unset($p->f);$p->f=2;return var_export($p->f,true);})());
t(fn()=>(function(){$p=new P;$n='fs';$p->{$n}=7;return var_export($p->fs,true);})());
t(fn()=>(function(){$p=new P;[$p->f,$p->fs]=[1,2];return var_export([$p->f,$p->fs],true);})());
t(fn()=>(function(){$p=new P;foreach([3] as $p->fs);return var_export($p->fs,true);})());
t(fn()=>(function(){$p=new P;$q=clone $p;$q->f=9;return var_export([$p->f,$q->f],true);})());
