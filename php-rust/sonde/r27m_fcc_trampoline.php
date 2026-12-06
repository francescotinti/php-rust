<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class G { private function j($q=1){return 'G::j';} private static function s($q=1){return 'G::s';} function __call($n,$a){return ['__call',$n,$a];} static function __callStatic($n,$a){return ['__callStatic',$n,$a];}
  static function in(){ return [static::zz(...), self::zz(...), G::zz(...)]; } }
$g=new G; $A=['q'=>1];
t('fc inst hidden', fn()=>(Closure::fromCallable([$g,'j']))(...$A));
t('fc inst missing', fn()=>(Closure::fromCallable([$g,'nope']))(...$A));
t('fc static hidden', fn()=>(Closure::fromCallable('G::s'))(...$A));
t('fc static hidden arr', fn()=>(Closure::fromCallable(['G','s']))(...$A));
t('fc static missing', fn()=>(Closure::fromCallable('G::nope'))(...$A));
t('fcc inst hidden', fn()=>($g->j(...))(...$A));
t('fcc inst missing', fn()=>($g->nope(...))(...$A));
t('fcc static hidden', fn()=>(G::s(...))(...$A));
t('fcc static missing', fn()=>(G::nope(...))(...$A));
foreach(G::in() as $i=>$f) t("in $i", fn()=>$f(...$A));
t('cufa inst hidden', fn()=>call_user_func_array([$g,'j'],$A));
t('cufa fc', fn()=>call_user_func_array(Closure::fromCallable([$g,'j']),$A));
t('pos fc', fn()=>(Closure::fromCallable([$g,'j']))(1,2));
t('pos fc static', fn()=>(Closure::fromCallable('G::s'))(1,2));
t('fc dyn value', fn()=>([$g,'j'](...))(...$A));
t('fc str value', fn()=>('G::s'(...))(...$A));
$h=[$g,'nope']; t('var fcc', fn()=>($h(...))(...$A));
t('cufa fcc', fn()=>call_user_func_array($g->j(...),$A));
t('refl', fn()=>(new ReflectionFunction(Closure::fromCallable([$g,'j'])))->getName());
t('refl fcc', fn()=>(new ReflectionFunction($g->j(...)))->getName());
t('is_callable name', function() use($g){ is_callable(Closure::fromCallable([$g,'j']), false, $n); return $n; });
t('var_dump', function() use($g){ ob_start(); var_dump(Closure::fromCallable([$g,'j'])); return preg_replace('/#\d+/', '#N', ob_get_clean()); });
t('array_map', fn()=>array_map(Closure::fromCallable([$g,'j']), [1,2]));
