<?php
declare(strict_types=1);
function t($n,$f){ echo "\n#$n "; try { $r=$f(); echo '|',var_export($r,true); } catch(Throwable $e){ echo '|',get_class($e),':',preg_replace('/, called in.*/','',$e->getMessage()); } echo ' ;'; }
class U { public float|string $fs=1.5; public ?float $nf=null; public int|float $if=0; public float|bool $fb=false; public self|float $sf=0.0; public static float|string $sfs=1.0; public readonly float|string $ro;
  function __construct(public float|array $p=2.0){ }
  function setRo($v){ $this->ro=$v; return $this->ro; } }
function pf(float|string $a){ return $a; } function pn(?float $a){ return $a; } function ps(U|float $a){ return $a; } function pd(float|string $a=5){ return $a; }
function pr(float|string &$a){ return $a; } function pv(float|string ...$a){ return $a; } function ret($a): float|string { return $a; }
t(1,fn()=>pf(5)); t(2,fn()=>pn(5)); t(3,fn()=>ps(5)); t(4,fn()=>pd()); t(5,function(){ $v=5; return [pr($v),$v]; }); t(6,fn()=>pv(1,2,'a'));
t(7,fn()=>ret(5)); t(8,function(){ $u=new U; $u->fs=5; return $u->fs; }); t(9,function(){ $u=new U; $u->nf=5; return $u->nf; });
t(10,function(){ $u=new U; $u->if=5; return $u->if; }); t(11,function(){ $u=new U; $u->fb=5; return $u->fb; }); t(12,function(){ $u=new U; $u->sf=5; return $u->sf; });
t(13,function(){ U::$sfs=5; return U::$sfs; }); t(14,fn()=>(new U)->setRo(5)); t(15,fn()=>(new U(5))->p); t(16,function(){ $u=new U; $r=&$u->fs; $r=5; return $u->fs; });
t(17,function(){ $u=new U; $u->fs+=1; return $u->fs; }); t(18,function(){ $u=new U; $u->if++; return $u->if; }); t(19,function(){ $u=new U; $n='fs'; $u->$n=7; return $u->$n; });
t(20,function(){ $u=new U; $u->fs=true; return $u->fs; }); t(21,function(){ $u=new U; $u->nf='1'; return $u->nf; }); t(22,function(){ $u=new U; $u->fs=null; return $u->fs; });
t(23,fn()=>call_user_func('pf', 5)); t(24,fn()=>call_user_func_array('pf', ['a'=>5])); t(25,fn()=>array_map('pf',[1,2])); t(26,function(){ $f=pf(...); return $f(3); });
t(27,function(){ $u=new U; foreach(['fs','nf','if','sf'] as $p){ $u->$p=PHP_INT_MAX; } return [$u->fs,$u->nf,$u->if,$u->sf]; });
t(28,function(){ $u=unserialize(serialize(new U(3.0))); $u->fs=4; return $u; }); t(29,function(){ $u=clone new U; $u->p=4; return $u->p; });
t(30,function(){ $a=['x'=>new U]; $a['x']->fs=9; return $a['x']->fs; });
echo "\n#31 end\n";
