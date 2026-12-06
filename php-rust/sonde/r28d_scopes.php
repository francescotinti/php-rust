<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

abstract class A0 { abstract static function w($a=1); static function amk(){ return static::w(...); } static function absf(){ return static::ab(...);} abstract static function ab($k=1); }
class A1 extends A0 { static function w($b=1){return ['A1::w',static::class,$b];} static function ab($l=1){return ['A1::ab',$l];} }
class A2 extends A1 { static function w($c=1){return ['A2::w',static::class,$c];} static function pmk(){ return parent::amk(); } static function ab($m=1){return ['A2::ab',$m];}
  }
interface I { static function w($i=1); }
class J implements I { static function w($j=1){ return ['J::w',$j]; } static function mk(){ return static::w(...); } }
class J2 extends J { static function w($j2=1){ return ['J2::w',$j2]; } }
enum En: int { case A=1; case B=2; static function w($e=1){ return ['En::w',$e]; } static function mk(){ return static::w(...); } function imk(){ return static::w(...); } function self(){ return static::from(...); } static function cs(){ return static::cases(...); } static function tf(){ return static::tryFrom(...); } }
class FW { static function __callStatic($n,$a){ return static::real(...$a); } static function real($r=1,$s=2){ return [static::class,$r,$s]; } static function mk(){ return static::virt(...); } static function mk2(){ return static::real(...); } }
class FW2 extends FW { static function real($r2=1,$s2=2){ return ['FW2',static::class,$r2,$s2]; } }
class SB { protected static function p($a=1){ return ['SB::p',static::class,$a]; } static function mk(){ return static::p(...); } }
class S1 extends SB { protected static function p($b=1){ return ['S1::p',static::class,$b]; } static function sib(){ return S2::p(...); } static function sibmk(){ return S2::mk(); } }
class S2 extends SB { protected static function p($c=1){ return ['S2::p',static::class,$c]; } }
class P0 { private static function m($a=1){ return ['P0::m',$a]; } static function mk(){ return static::m(...); } static function smk(){ return self::m(...); } }
class P1 extends P0 { private static function m($b=1){ return ['P1::m',$b]; } static function mk1(){ return static::m(...); } static function __callStatic($n,$a){ return ['P1::cs',$n,$a]; } }
class P2 extends P1 { private static function m($c=1){ return ['P2::m',$c]; } static function mk2(){ return static::m(...); } }
$k=fn($n)=>[$n=>7];
t('abs A1', fn()=>(A1::amk())(...$k('b')));
t('abs A2', fn()=>(A2::amk())(...$k('c')));
t('abs ab A2', fn()=>(A2::absf())(...$k('m')));
t('abs ab A1', fn()=>(A1::absf())(...$k('l')));
t('parent fwd', fn()=>(A2::pmk())(...$k('c')));
t('iface J', fn()=>(J::mk())(...$k('j')));
t('iface J2', fn()=>(J2::mk())(...$k('j2')));
t('enum mk', fn()=>(En::mk())(...$k('e')));
t('enum imk', fn()=>(En::A->imk())(...$k('e')));
t('enum from', fn()=>(En::A->self())(2));
t('enum from named', fn()=>(En::A->self())(...['value'=>2]));
t('enum from bad', fn()=>(En::A->self())(...['v'=>2]));
t('enum cases', fn()=>count((En::cs())()));
t('enum tryFrom', fn()=>(En::tf())(9));
t('enum tryFrom named', fn()=>(En::tf())(...['value'=>1]));
t('FW virt', fn()=>(FW::mk())(5,6));
t('FW2 virt', fn()=>(FW2::mk())(5,6));
t('FW2 virt named', fn()=>(FW2::mk())(...['r2'=>5]));
t('FW2 real', fn()=>(FW2::mk2())(...['s2'=>5]));
t('FW direct', fn()=>FW2::virt(5));
t('sib mk S1', fn()=>(S1::mk())(...$k('b')));
t('sib mk S2', fn()=>(S2::mk())(...$k('c')));
t('sib S1->S2', fn()=>(S1::sib())(...$k('c')));
t('sib S1->S2 mk', fn()=>(S1::sibmk())(...$k('c')));
t('sib outside', fn()=>(S1::p(...))(1));
t('priv P0', fn()=>(P0::mk())(...$k('a')));
t('priv P1 mk', fn()=>(P1::mk())(...$k('a')));
t('priv P1 mk1', fn()=>(P1::mk1())(...$k('b')));
t('priv P2 mk', fn()=>(P2::mk())(...$k('a')));
t('priv P2 mk1', fn()=>(P2::mk1())(...$k('b')));
t('priv P2 mk2', fn()=>(P2::mk2())(...$k('c')));
t('priv P2 smk', fn()=>(P2::smk())(...$k('a')));
t('priv P2 mk pos', fn()=>(P2::mk())(3));
t('priv P2 mk1 pos', fn()=>(P2::mk1())(3));
t('priv P1 mk pos', fn()=>(P1::mk())(3));
