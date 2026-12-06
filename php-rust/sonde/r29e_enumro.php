<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

enum E:int{ case A=1; case B=2;
 function im($x=1){return [$this->name,$x];} static function sm($x=1){return ['sm',$x];} private function pm($x=1){return ['pm',$this->name,$x];} private static function psm($x=1){return ['psm',$x];}
 function mk($w){return match($w){1=>$this->im(...),2=>self::sm(...),3=>static::sm(...),4=>$this->pm(...),5=>self::psm(...),6=>static::psm(...),7=>self::from(...),8=>static::tryFrom(...),9=>self::cases(...),10=>Closure::fromCallable([$this,'pm']),11=>Closure::fromCallable('self::psm'),12=>E::from(...)};}
 static function smk($w){return match($w){2=>self::sm(...),3=>static::sm(...),5=>self::psm(...),7=>self::from(...)};}
 const F=self::A; }
enum U{ case X; function __call($n,$a){return ['ucall',$this->name,$n,$a];} static function __callStatic($n,$a){return ['ucs',$n,$a];} function mk(){return [$this->zz(...),self::zz(...),static::zz(...)];} }
final readonly class RO{ function __construct(public int $v=1,public ?Closure $c=null){} function m($a=1){return ['RO::m',$this->v,$a];} private function p($a=1){return ['RO::p',$this->v,$a];} static function s($a=1){return ['RO::s',$a];}
 function mk(){return [$this->m(...),$this->p(...),self::s(...),static::s(...)];} static function make(){return new self(7,self::s(...));} }
class CD{ public $c; public static $log=[]; function __construct(){ $this->c=[$this->m(...),self::s(...),static::s(...),$this->p(...),Closure::fromCallable([$this,'p'])]; } private function p($a=1){return ['CD::p',static::class,$a];} function m($a=1){return ['CD::m',static::class,$a];} static function s($a=1){return ['CD::s',static::class,$a];}
 function __destruct(){ $f=$this->p(...); self::$log[]=$f(...['a'=>'d']); $g=static::s(...); self::$log[]=$g(...['a'=>'d2']); } }
class CD2 extends CD{}
for($w=1;$w<=12;$w++){ echo "-- E $w\n"; t(fn()=>nm(E::B->mk($w))); t(fn()=>(E::B->mk($w))(1)); t(fn()=>(E::B->mk($w))(...['x'=>2])); t(fn()=>(E::B->mk($w))(...['value'=>2])); t(fn()=>call_user_func_array(E::B->mk($w),['value'=>1,'x'=>1])); }
foreach([2,3,5,7] as $w){ echo "-- sE $w\n"; t(fn()=>nm(E::smk($w))); t(fn()=>(E::smk($w))(...['x'=>2])); t(fn()=>(E::smk($w))(...['value'=>2])); }
t(fn()=>array_map('nm',U::X->mk())); t(fn()=>array_map(fn($c)=>$c(...['k'=>1]),U::X->mk())); t(fn()=>nm(U::zz(...))); t(fn()=>(U::zz(...))(...['k'=>1]));
t(fn()=>nm(E::F->im(...))); t(fn()=>array_map(E::from(...),[1,2])); t(fn()=>array_map(E::tryFrom(...),[1,3])); t(fn()=>(E::cases(...))());
t(fn()=>nm(E::from(...))); t(fn()=>nm(E::cases(...))); t(fn()=>nm(Closure::fromCallable('E::tryFrom'))); t(fn()=>nm(Closure::fromCallable([E::A,'im'])));
t(fn()=>(E::from(...))(...['value'=>1],...['x'=>1])); t(fn()=>(E::from(...))(1,2)); t(fn()=>(E::from(...))());
t(fn()=>array_map('nm',(new RO)->mk())); t(fn()=>array_map(fn($c)=>$c(...['a'=>5]),(new RO(3))->mk()));
t(fn()=>(RO::make()->c)(...['a'=>4])); t(fn()=>nm(RO::make()->c));
t(fn()=>x(((new RO)->mk()[0])->bindTo(new RO(9)))); t(fn()=>(((new RO)->mk()[1])->bindTo(new RO(9)))(2));
t(fn()=>array_map('nm',(new CD)->c)); t(fn()=>array_map(fn($c)=>$c(...['a'=>5]),(new CD2)->c)); t(fn()=>array_map('nm',(new CD2)->c));
t(function(){CD::$log=[];$o=new CD2;unset($o);return CD::$log;});
t(function(){CD::$log=[];$o=new CD;$c=$o->c[3];unset($o);return [$c(3),CD::$log];});
