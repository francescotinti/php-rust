<?php
function t($l,callable $f){echo "$l: ";try{$r=@$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class S { function im(){return 'im:'.get_class($this);}
 function a(){ return Closure::fromCallable('S::im'); } function b(){ return Closure::fromCallable(['S','im']); } function c(){ return Closure::fromCallable('self::im'); }
 function d(){ return Closure::fromCallable([static::class,'im']);} function e(){ return Closure::fromCallable(static::class.'::im'); } function f(){ return Closure::fromCallable('S2::im'); } function g(){ return Closure::fromCallable(['S2','im']); }
 function h(){ return S2::im(...); } function i(){ return static::im(...); } function j(){ $n='S2'; return $n::im(...); } function k(){ return S::im(...); }
 static function st($w){ return match($w){ 1=>static::im(...), 2=>Closure::fromCallable(['S','im']), 3=>S::im(...) }; }
 function viaThis($w){ return $this->st($w); } function viaStatic($w){ return static::st($w); }
}
class S2 extends S{ function l(){ return S::im(...); } function m(){ return Closure::fromCallable(['S','im']); } function n(){ return Closure::fromCallable('S::im'); } function o(){ return parent::a(); } }
class U { function p(){ return S::im(...); } function q(){ return Closure::fromCallable(['S','im']); } }
foreach(['a','b','c','d','e','f','g','h','i','j','k'] as $m){ t("S.$m", fn()=>((new S)->$m())()); t("S2.$m", fn()=>((new S2)->$m())()); }
foreach(['l','m','n','o'] as $m) t("S2.$m", fn()=>((new S2)->$m())());
foreach(['p','q'] as $m) t("U.$m", fn()=>((new U)->$m())());
foreach([1,2,3] as $w){ t("viaThis $w", fn()=>((new S)->viaThis($w))()); t("viaStatic $w", fn()=>((new S)->viaStatic($w))()); }
t("glob str", fn()=>(Closure::fromCallable('S::im'))());
