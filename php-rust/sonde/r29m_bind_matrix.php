<?php
set_error_handler(function($no,$s){ echo "Warning: $s | "; return true; });
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),$r->getClosureCalledClass()?->getName(),is_object($r->getClosureThis())?get_class($r->getClosureThis()):null]; }
class K{
 public $id='K';
 private function pm($a=0){return ['K::pm',static::class,get_class($this),$a];}
 public function um($a=0){return ['K::um',static::class,get_class($this),$a];}
 public static function us($a=0){return ['K::us',static::class,$a];}
 function __call($n,$a){return ['call',static::class,get_class($this),$n,$a];}
 static function __callStatic($n,$a){return ['callStatic',static::class,$n,$a];}
 function inst($k){ switch($k){
  case 'this-pm': return $this->pm(...); case 'this-um': return $this->um(...); case 'this-us': return $this->us(...); case 'this-nope': return $this->nope(...);
  case 'static-um': return static::um(...); case 'self-um': return self::um(...); case 'K-um': return K::um(...); case 'static-us': return static::us(...);
  case 'static-nope': return static::nope(...); case 'self-nope': return self::nope(...); case 'K-nope': return K::nope(...);
  case 'fc-arr-um': return Closure::fromCallable(['K','um']); case 'fc-str-us': return Closure::fromCallable('K::us'); case 'fc-arr-nope': return Closure::fromCallable(['K','nope']); case 'fc-this-pm': return Closure::fromCallable([$this,'pm']);
  case 'plain': return function($a=0){ return ['plain',static::class,get_class($this),$a]; }; case 'plain-static': return static function($a=0){ return ['plain-static',static::class,$a]; };
 } }
 static function stat($k){ switch($k){
  case 'static-us': return static::us(...); case 'static-nope': return static::nope(...); case 'self-nope': return self::nope(...); case 'K-nope': return K::nope(...);
  case 'fc-str-us': return Closure::fromCallable('K::us'); case 'fc-arr-nope': return Closure::fromCallable(['K','nope']);
  case 'plain': return function($a=0){ return ['plain',static::class,$a]; };
 } }
}
class K2 extends K{ public $id='K2'; }
class X{ public $id='X'; }
$kinds=['this-pm','this-um','this-us','this-nope','static-um','self-um','K-um','static-us','static-nope','self-nope','K-nope','fc-arr-um','fc-str-us','fc-arr-nope','fc-this-pm','plain','plain-static'];
$skinds=['static-us','static-nope','self-nope','K-nope','fc-str-us','fc-arr-nope','plain'];
$mk=[];
foreach(['K','K2'] as $c){ foreach($kinds as $k) $mk["$c.i.$k"]=fn()=>(new $c)->inst($k); foreach($skinds as $k) $mk["$c.s.$k"]=fn()=>$c::stat($k); }
$thises=['null'=>fn()=>null,'K'=>fn()=>new K,'K2'=>fn()=>new K2,'X'=>fn()=>new X];
$scopes=['none'=>null,'static'=>'static','K'=>'K','K2'=>'K2','X'=>'X'];
foreach($mk as $L=>$make){
 t("$L st", fn()=>st($make()));
 t("$L call", fn()=>($make())(1));
 t("$L named", fn()=>($make())(...['a'=>1]));
 foreach($thises as $tn=>$tf){
  foreach($scopes as $sn=>$sv){
   t("$L bindTo($tn,$sn)", function() use($make,$tf,$sn,$sv){ $f=$make(); $g=$sn==='none'?$f->bindTo($tf()):$f->bindTo($tf(),$sv); return $g===null?'NULL':[st($g),$g(2)]; });
  }
  if($tn!=='null') t("$L ->call($tn)", fn()=>$make()->call($tf(),3));
 }
}