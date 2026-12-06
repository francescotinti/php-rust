<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class K{ public $id='k'; function im($a=1){return ['im',isset($this)?$this->id:'-',static::class,$a];} static function sm($a=1){return ['sm',static::class,$a];}
 private function pm($a=1){return ['pm',$this->id,static::class,$a];}
 function __call($n,$a){return ['call',$this->id,$n];} static function __callStatic($n,$a){return ['cs',static::class,$n];}
 function mk($w){return match($w){'plain'=>function($a=1){return ['plain',isset($this)?$this->id:'-',static::class,$a];},'static'=>static function($a=1){return ['static',static::class,$a];},
  'arrow'=>fn($a=1)=>['arrow',isset($this)?$this->id:'-',$a],'im'=>$this->im(...),'pm'=>$this->pm(...),'sm'=>K::sm(...),'tsm'=>$this->sm(...),'tr'=>$this->zz(...),'ftr'=>Closure::fromCallable([$this,'zz'])};}
 static function smk($w){return match($w){'plain'=>function($a=1){return ['splain',isset($this)?$this->id:'-',static::class,$a];},'sm'=>static::sm(...),'str'=>static::zz(...),'fstr'=>Closure::fromCallable('K::zz')};} }
class K2 extends K{ public $id='k2'; }
class X{ public $id='x'; }
$TH=['null'=>null,'K'=>new K,'K2'=>new K2,'X'=>new X];
$SC=['none'=>0,'static'=>'static','K'=>'K','K2'=>'K2','X'=>'X','oK2'=>new K2,'std'=>'stdClass'];
function one($c,$th,$sc,$how){ if($how==='bindTo') $r=$sc===0?$c->bindTo($th):$c->bindTo($th,$sc); elseif($how==='bind') $r=$sc===0?Closure::bind($c,$th):Closure::bind($c,$th,$sc); else return $c->call($th,9);
 if($r===null) return 'NULL'; $rf=new ReflectionFunction($r); return [$r(9),$rf->getClosureScopeClass()?->name,$rf->getClosureCalledClass()?->name,$rf->isStatic()]; }
$mk=[[new K,'plain'],[new K,'static'],[new K,'arrow'],[new K,'im'],[new K,'pm'],[new K,'sm'],[new K,'tsm'],[new K,'tr'],[new K,'ftr'],[new K2,'im'],[new K2,'pm'],[new K2,'tsm'],[new K2,'tr'],['K','plain'],['K','sm'],['K','str'],['K','fstr'],['K2','sm'],['K2','str']];
foreach($mk as [$o,$w]) foreach($TH as $tn=>$th) { foreach($SC as $sn=>$sc) foreach(['bindTo','bind'] as $how){
  echo "-- ",is_object($o)?get_class($o):"s$o"," $w th=$tn sc=$sn $how\n";
  t(fn()=>one(is_object($o)?$o->mk($w):$o::smk($w),$th,$sc,$how)); }
  if($th!==null){ echo "-- ",is_object($o)?get_class($o):"s$o"," $w th=$tn call\n"; t(fn()=>one(is_object($o)?$o->mk($w):$o::smk($w),$th,0,'call')); } }
