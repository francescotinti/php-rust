<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

#[Attribute] class At { function __construct(public $f=null){} }
class P { public $tag='p'; private $pv='pv';
  const CF = static function(){ return 'cf'; };
  public $df = null;
  function __construct(public $pf = new At()) {}
  #[At(static function(){ return 'attr'; })] function wa(){ return (new ReflectionMethod($this,'wa'))->getAttributes()[0]->newInstance()->f; }
  function sf(){ return static fn()=>static::class; }
  function sfn(){ return static function(){ return static::class; }; }
  function nf(){ return fn()=>get_class($this); }
  function sft(){ return static fn()=>$this->tag; }
  function sfp(){ return static fn($o)=>$o->pv; }
}
class K extends P {} class U { public $tag='u'; }
$objs=['null'=>null,'P'=>new P,'K'=>new K,'U'=>new U];
$scopes=['none'=>0,'static'=>'static','P'=>'P','K'=>'K','U'=>'U','objU'=>new U,'Closure'=>'Closure'];
foreach(['sf','sfn','nf','sft'] as $mk) foreach($objs as $on=>$ob) foreach($scopes as $sn=>$sc){
  t("bindTo.$mk.$on.$sn", function() use($mk,$ob,$sc){ $f=(new K)->$mk(); $g=$sc===0? $f->bindTo($ob): $f->bindTo($ob,$sc); return $g===null?'NULL':$g(); });
  t("bind.$mk.$on.$sn", function() use($mk,$ob,$sc){ $f=(new K)->$mk(); $g=$sc===0? Closure::bind($f,$ob): Closure::bind($f,$ob,$sc); return $g===null?'NULL':$g(); });
}
foreach(['sf','sfn','nf','sft'] as $mk) foreach(['P'=>new P,'K'=>new K,'U'=>new U] as $on=>$ob) t("call.$mk.$on", fn()=>(new K)->$mk()->call($ob));
t('sfp1', fn()=>(new K)->sfp()(new P)); t('sfp2', fn()=>(new K)->sfp()->bindTo(null,U::class)(new P));
t('cf', fn()=>(P::CF)()); t('wa', fn()=>((new P)->wa())());
t('rf1', fn()=>(new ReflectionFunction((new K)->sf()))->isStatic());
t('rf2', fn()=>(new ReflectionFunction((new K)->sf()))->getClosureThis());
t('rf3', fn()=>(new ReflectionFunction((new K)->sf()))->getClosureScopeClass()->name);
t('vd', function(){ ob_start(); var_dump((new K)->sf()); return preg_replace('/#\d+/','#N',ob_get_clean()); });
t('vd2', function(){ ob_start(); var_dump((new K)->nf()); return preg_replace('/#\d+/','#N',ob_get_clean()); });
t('pr', function(){ return preg_replace('/#\d+/','#N',print_r((new K)->sf(),true)); });
