<?php
declare(strict_types=1);
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class P { public float|string $fs=1.5; public ?float $nf=null; public self|float $sf=0.0; public int|float $if=0; public float $f=0.0; public float|bool $fb=false; public readonly float|string $ro;
  public static float|string $sfs='a'; public float|array $fa=[]; 
  function __construct(public float|null|P $pp=3, float|string $r=7){ $this->ro=$r; }
  function setRef(){ $x=&$this->fs; $x=5; return $this->fs; } }
$d=fn($v)=>var_export($v,true);
t('fs int', function() use($d){$p=new P;$p->fs=5;return $d($p->fs);});
t('nf int', function() use($d){$p=new P;$p->nf=5;return $d($p->nf);});
t('sf int', function() use($d){$p=new P;$p->sf=5;return $d($p->sf);});
t('if int', function() use($d){$p=new P;$p->if=5;return $d($p->if);});
t('f int', function() use($d){$p=new P;$p->f=5;return $d($p->f);});
t('fb int', function() use($d){$p=new P;$p->fb=5;return $d($p->fb);});
t('fa int', function() use($d){$p=new P;$p->fa=5;return $d($p->fa);});
t('ctor default', function() use($d){$p=new P;return [$d($p->pp),$d($p->ro)];});
t('ctor args', function() use($d){$p=new P(4,9);return [$d($p->pp),$d($p->ro)];});
t('ctor named', function() use($d){$p=new P(r:2);return [$d($p->pp),$d($p->ro)];});
t('ctor spread', function() use($d){$p=new P(...['r'=>2,'pp'=>8]);return [$d($p->pp),$d($p->ro)];});
t('static', function() use($d){P::$sfs=5;return $d(P::$sfs);});
t('ref', function() use($d){$p=new P;return $d($p->setRef());});
t('inc', function() use($d){$p=new P;$p->fs=1;$p->fs++;return $d($p->fs);});
t('pluseq', function() use($d){$p=new P;$p->nf=1;$p->nf+=2;return $d($p->nf);});
t('dyn name', function() use($d){$p=new P;$n='fs';$p->$n=7;return $d($p->$n);});
t('str into f', function(){$p=new P;$p->f='5';return $p->f;});
t('bool into fs', function(){$p=new P;$p->fs=true;return $p->fs;});
t('null into fs', function(){$p=new P;$p->fs=null;return $p->fs;});
t('obj into sf', function(){$p=new P;$p->sf=new P;return get_class($p->sf);});
t('std into sf', function(){$p=new P;$p->sf=new stdClass;return 1;});
t('ro again', function(){$p=new P;$p->ro=1;return 1;});
t('clone with', function() use($d){$p=new P;$q=clone $p;$q->fs=3;return [$d($p->fs),$d($q->fs)];});
t('arr elem', function() use($d){$p=new P;$p->fa=[1];$p->fa[]=2;return $d($p->fa);});
t('unset+set', function() use($d){$p=new P;unset($p->fs);$p->fs=2;return $d($p->fs);});
t('serialize', function(){$p=new P;$p->fs=2;return serialize($p);});
t('json', function(){$p=new P;$p->fs=2;$p->sf=3;return json_encode($p);});
function pf(float|string $a, ?float $b=4, P|float ...$c){ return var_export([$a,$b,$c],true); }
t('param', fn()=>pf(1));
t('param named', fn()=>pf(b:2,a:1));
t('param spread', fn()=>pf(...['a'=>1,'b'=>2]));
t('param cufa', fn()=>call_user_func_array('pf',['a'=>1,'b'=>2]));
t('param map', fn()=>array_map('pf',[1],[2]));
t('ret', fn()=>var_export((function():float|string{ return 5; })(),true));
t('byref param', function(){ $f=function(float|string &$x){}; $v=5; $f($v); return var_export($v,true); });
