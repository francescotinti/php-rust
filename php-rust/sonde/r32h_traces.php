<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

function tr(){ $o=[]; foreach(debug_backtrace() as $f){ $o[]=($f['class']??'').($f['type']??'').$f['function'].(isset($f['object'])?'@'.get_class($f['object']):''); } return implode(' < ',array_slice($o,1,3)); }
function ex(){ $e=new Exception; $o=[]; foreach($e->getTrace() as $f){ $o[]=($f['class']??'').($f['type']??'').$f['function']; } return implode(' < ',array_slice($o,1,3)); }
class P {
  function im(){ return tr(); } static function sm(){ return tr(); }
  function ime(){ return ex(); } static function sme(){ return ex(); }
  function __call($n,$a){ return tr(); } static function __callStatic($n,$a){ return tr(); }
  function r($w){ $k=new K; return match($w){
    1=>(static fn()=>tr())(), 2=>(fn()=>tr())(), 3=>(static function(){ return tr(); })(), 4=>(static fn()=>ex())(),
    5=>(static fn()=>self::sm())(), 6=>(static fn()=>static::sme())(), 7=>P::im(), 8=>P::ime(), 9=>P::sm(), 10=>[$this,'im'](...)(), 11=>['P','sm'](...)(), 12=>'P::sm'(...)(),
    13=>[$k,'sm'](...)(), 14=>$this->sm(...)(), 15=>self::im(...)(), 16=>static::sm(...)(), 17=>P::zz(), 18=>self::zz(...)(), 19=>[$this,'zz'](...)(), 20=>['P','zz'](...)(),
    21=>(static fn()=>P::zz())(), 22=>(static fn()=>self::zz(...)())(), 23=>array_map(static fn($x)=>tr(),[1])[0], 24=>call_user_func(static fn()=>tr()), 25=>(static fn()=>(fn()=>tr())())(),
    26=>P::ime(...)(), 27=>[$k,'ime'](...)(), 28=>(static fn()=>static::sm(...))()(), 29=>parent_less(), 30=>(new ReflectionMethod('P','im'))->invoke($this),
    31=>(static fn()=>(new Exception)->getTraceAsString())(), 32=>(fn()=>(new Exception)->getTraceAsString())(), 33=>P::ts(), 34=>['P','sts'](...)(), 35=>[$this,'ts'](...)(),
  }; }
  function ts(){ return preg_replace('/\(\d+\)/','(N)',(new Exception)->getTraceAsString()); } static function sts(){ return preg_replace('/\(\d+\)/','(N)',(new Exception)->getTraceAsString()); }
}
function parent_less(){ return tr(); }
class K extends P {}
foreach([new P,new K] as $o) for($i=1;$i<=35;$i++){ t(get_class($o).$i, fn()=>preg_replace('/\(\d+\)/','(N)',$o->r($i))); }
