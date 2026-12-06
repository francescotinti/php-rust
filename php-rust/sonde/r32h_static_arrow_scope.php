<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class B0 { protected $bp='bp'; private $bq='bq'; protected function bpm(){return 'bpm';} }
class P extends B0 { public $tag='p'; private $priv='pv'; protected $prot='pt'; private static $sps='sps'; private const PC='pc';
  private function pm(){return 'pm';} protected function qm(){return 'qm';} private static function psm(){return 'psm:'.static::class;}
  function b1(){ return (static fn()=>get_class())(); }
  function b2(){ return (static function(){ return get_class(); })(); }
  function b3(){ return (static fn()=>get_parent_class())(); }
  function b4(){ return (static function(){ return get_parent_class(); })(); }
  function b5(){ $o=$this; return (static fn()=>$o->priv.$o->prot)(); }
  function b6(){ $o=$this; return (static fn()=>$o->pm().$o->qm())(); }
  function b7(){ return (static fn()=>self::psm().static::psm().P::psm())(); }
  function b8(){ return (static fn()=>self::$sps.self::PC.static::PC)(); }
  function b9(){ $o=$this; return (static fn()=>get_object_vars($o))(); }
  function b10(){ $o=$this; return (static fn()=>[method_exists($o,'pm'), is_callable([$o,'pm']), is_callable('P::psm'), is_callable([$o,'qm'])])(); }
  function b11(){ $o=$this; return (static fn()=>property_exists($o,'priv'))(); }
  function b12(){ return (static fn()=>get_class_methods('P'))(); }
  function b13(){ return (static fn()=>array_keys(get_class_vars('P')))(); }
  function b14(){ $o=$this; return (static fn()=>call_user_func([$o,'pm']))(); }
  function b15(){ return (static fn()=>call_user_func('P::psm').call_user_func([P::class,'psm']).call_user_func('static::psm'))(); }
  function b16(){ return (static fn()=>call_user_func('self::psm'))(); }
  function b17(){ $o=$this; return (static fn()=>(array)$o)(); }
  function b18(){ $o=$this; return (static fn()=>isset($o->priv))(); }
  function b19(){ $o=$this; return (static fn()=>(function(){return $this->priv;})->call($o))(); }
  function b20(){ return (static fn()=>get_called_class())(); }
  function b21(){ return (static fn()=>__CLASS__.'|'.__FUNCTION__.'|'.__METHOD__)(); }
  function b22(){ return (static fn()=>static::class)(); }
  function b23(){ $o=$this; return (static fn()=>$o->bp.$o->bpm())(); }
  function b24(){ $o=$this; return (static fn()=>$o->bq)(); }
  function b25(){ return (static fn()=>(new ReflectionClass(static::class))->getShortName())(); }
  function b26(){ return (static fn()=>array_map(fn($x)=>get_class(), [1]))(); }
  function b27(){ return (static fn()=>array_map(static fn($x)=>self::psm(), [1]))(); }
  function b28(){ return (static fn()=>debug_backtrace()[0]['class'] ?? 'none')(); }
  function b29(){ return (static fn()=>isset(debug_backtrace()[0]['object']))(); }
  function b30(){ return (static fn()=>debug_backtrace()[0]['type'] ?? 'none')(); }
  function b31(){ return (fn()=>debug_backtrace()[0]['type'] ?? 'none')(); }
  function b32(){ return (static fn()=>(new Exception)->getTrace()[0]['function'])(); }
  function b33(){ $o=$this; return (static fn()=>clone $o)()->tag; }
  function b34(){ return (static fn()=>constant('self::PC'))(); }
  function b35(){ return (static fn()=>defined('self::PC'))(); }
  function b36(){ $o=$this; return (static fn()=>array_map([$o,'pm'],[1]))(); }
  function b37(){ $o=$this; return (static fn()=>iterator_to_array((function() use($o){ yield $o->priv; })()))(); }
  function b38(){ $o=$this; $f=static fn()=>$o->priv='z'; $f(); return $this->priv; }
  function b39(){ $o=$this; return (static fn()=>unserialize(serialize($o))->priv)(); }
  function b40(){ $o=$this; return (static fn()=>var_export($o,true))(); }
  function b41(){ $o=$this; return (static fn()=>print_r($o,true))(); }
  function b42(){ $o=$this; return (static fn()=>json_encode(get_mangled_object_vars($o)))(); }
  function b43(){ $o=$this; $r=[]; (static function() use($o,&$r){ foreach($o as $k=>$v) $r[]=$k; })(); return $r; }
  function b44(){ $o=$this; return (static fn()=>(function() use($o){ $r=[]; foreach($o as $k=>$v) $r[]=$k; return $r; })())(); }
  function b45(){ return (static fn()=>func_num_args())(1,2,3); }
}
class K extends P { }
foreach([new P,new K] as $o) for($i=1;$i<=45;$i++){ $m="b$i"; t(get_class($o).$i, fn()=>$o->$m()); }
