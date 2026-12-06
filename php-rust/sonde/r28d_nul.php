<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class G { private function j($q=1){return 'G::j';} private static function s($q=1){return 'G::s';}
  function __call($n,$a){return ['__call',bin2hex($n),$a];}
  static function __callStatic($n,$a){return ['__callStatic',bin2hex($n),$a];} }
class N { private function j($q=1){return 'N::j';} private static function s($q=1){return 'N::s';} function pub($q=1){return 'N::pub';} static function spub($q=1){return 'N::spub';}}
class NC { private function j($q=1){return 'N::j';} function __call($n,$a){return ['__call',bin2hex($n),$a];} }
class NS { private static function s($q=1){return 'N::s';} private function j($q=1){return 'j';} static function __callStatic($n,$a){return ['__callStatic',bin2hex($n),$a];} }
$g=new G; $n=new N; $A=['a'=>1];
$m0="\0j"; $m1="\0\0j"; $m2="\0nope"; $m3="\0\0nope"; $m4="j\0"; 
foreach([$m0,$m1,$m2,$m3,$m4] as $i=>$m){
 t("dyn $i", fn()=>$g->$m(1));
 t("dyn static $i", fn()=>G::$m(1));
 t("fcc $i", fn()=>($g->$m(...))(1));
 t("fcc named $i", fn()=>($g->$m(...))(...$A));
 t("fcc static $i", fn()=>(G::$m(...))(1));
 t("fcc static named $i", fn()=>(G::$m(...))(...$A));
 t("fc $i", fn()=>(Closure::fromCallable([$g,$m]))(1));
 t("fc named $i", fn()=>(Closure::fromCallable([$g,$m]))(...$A));
 t("fc static $i", fn()=>(Closure::fromCallable(['G',$m]))(1));
 t("fc str $i", fn()=>(Closure::fromCallable("G::$m"))(1));
 t("cufa $i", fn()=>call_user_func_array([$g,$m],$A));
 t("cufa fcc $i", fn()=>call_user_func_array($g->$m(...),$A));
 t("cuf $i", fn()=>call_user_func([$g,$m],1));
 t("N fcc $i", fn()=>($n->$m(...))(1));
 t("N dyn $i", fn()=>$n->$m(1));
 t("is_callable $i", fn()=>[is_callable([$g,$m]),is_callable([$n,$m]),is_callable("G::$m"),is_callable("N::$m")]);
 t("method_exists $i", fn()=>[method_exists($g,$m),method_exists($n,$m)]);
}
t('N fcc priv', fn()=>($n->j(...))(1));
t('N fcc priv static', fn()=>(N::s(...))(1));
t('N fc priv', fn()=>(Closure::fromCallable([$n,'j']))(1));
t('N fc priv static', fn()=>(Closure::fromCallable('N::s'))(1));
t('N fc priv static arr', fn()=>(Closure::fromCallable(['N','s']))(1));
t('N fcc missing', fn()=>($n->nope(...))(1));
t('N fcc static missing', fn()=>(N::nope(...))(1));
t('N cuf priv', fn()=>call_user_func([$n,'j'],1));
t('N cufa priv', fn()=>call_user_func_array([$n,'j'],$A));
t('N cufa priv static', fn()=>call_user_func_array('N::s',$A));
t('N is_callable', fn()=>[is_callable([$n,'j']),is_callable('N::s'),is_callable([$n,'pub']),is_callable('N::pub'),is_callable('N::spub')]);
t('NC static fcc on inst-only __call', fn()=>(NC::j(...))(1));
t('NC fc static', fn()=>(Closure::fromCallable('NC::j'))(1));
t('NS inst fcc', fn()=>((new NS)->s(...))(1));
t('NS inst fcc j', fn()=>((new NS)->j(...))(1));
t('NS inst fc j', fn()=>(Closure::fromCallable([new NS,'j']))(1));
t('NS static j', fn()=>(NS::j(...))(1));
t('N pub static fcc', fn()=>(N::pub(...))(1));
t('N pub fc str', fn()=>(Closure::fromCallable('N::pub'))(1));
t('array_map hidden', fn()=>array_map([$g,'j'],[1]));
t('array_map hidden N', fn()=>array_map([$n,'j'],[1]));
t('usort hidden', function() use($g){$a=[2,1];usort($a,[$g,'j']);return $a;});
t('array_map str hidden', fn()=>array_map('G::s',[1]));
t('array_map str hidden N', fn()=>array_map('N::s',[1]));
