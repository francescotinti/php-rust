<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class B{ static function w($a=1,$b=2){return [static::class,'B::w',func_get_args()];}
  private static function pv($a=1){return [static::class,'B::pv',$a];}
  protected static function pt($a=1){return [static::class,'B::pt',$a];}
  static function mk(){ return static::w(...); }
  static function mkc(){ return function(){ return static::w(...); }; }
  static function mksc(){ return static function(){ return static::w(...); }; }
  static function mkarrow(){ return fn()=>static::w(...); }
  static function mkpv(){ return static::pv(...); }
  static function mkpt(){ return static::pt(...); }
  function imk(){ return static::w(...); }
  static function gen(){ yield static::w(...); }
  static function __callStatic($n,$a){return ['B::__callStatic',static::class,$n,$a];}
}
class D extends B{ static function w($x=1,$y=2){return [static::class,'D::w',func_get_args()];}
  protected static function pt($z=1){return [static::class,'D::pt',$z];} }
class E extends D{ private static function pv($q=1){return [static::class,'E::pv',$q];} }
class U{ static function w($u=9){return ['U::w',$u];} }
$N=['y'=>5]; $P=[7,8];
t('mk D named', fn()=>(D::mk())(...$N));
t('mk D pos', fn()=>(D::mk())(...$P));
t('mk B named', fn()=>(B::mk())(...['b'=>3]));
t('mk E', fn()=>(E::mk())(...$N));
t('mkc D', fn()=>(D::mkc())()(...$N));
t('mksc D', fn()=>(D::mksc())()(...$N));
t('mkarrow D', fn()=>(D::mkarrow())()(...$N));
t('mkc bind U', fn()=>(Closure::bind(B::mkc(),null,U::class))()(...['u'=>3]));
t('mkc bind D', fn()=>(Closure::bind(B::mkc(),null,D::class))()(...$N));
t('mkc bindTo D obj', fn()=>(B::mkc()->bindTo(new D))()(1));
t('mkc bindTo E scope', fn()=>(B::mkc()->bindTo(null,E::class))()(1));
t('mksc bind D', fn()=>(Closure::bind(B::mksc(),null,D::class))()(...$N));
t('mkarrow bind D', fn()=>(Closure::bind(B::mkarrow(),null,D::class))()(...$N));
t('mkpv B', fn()=>(B::mkpv())(4));
t('mkpv D', fn()=>(D::mkpv())(4));
t('mkpv E', fn()=>(E::mkpv())(4));
t('mkpv E named', fn()=>(E::mkpv())(...['a'=>4]));
t('mkpv E named q', fn()=>(E::mkpv())(...['q'=>4]));
t('mkpt B', fn()=>(B::mkpt())(4));
t('mkpt D', fn()=>(D::mkpt())(...['z'=>4]));
t('mkpt E', fn()=>(E::mkpt())(...['z'=>4]));
t('imk D', fn()=>((new D)->imk())(...$N));
t('imk E', fn()=>((new E)->imk())(...$N));
t('gen D', fn()=>(D::gen()->current())(...$N));
t('gen E', function(){foreach(E::gen() as $f) return $f(...['y'=>5,'x'=>2]);});
t('array_map', fn()=>array_map(D::mk(),[1,2],[3,4]));
t('cuf', fn()=>call_user_func(D::mk(),1,2));
t('cufa', fn()=>call_user_func_array(D::mk(),['y'=>1]));
t('cufa mixed', fn()=>call_user_func_array(D::mk(),[3,'y'=>1]));
t('usort', function(){$a=[3,1,2];usort($a,D::mk());return $a;});
t('refl name', fn()=>(new ReflectionFunction(D::mk()))->getName());
t('refl params', fn()=>array_map(fn($p)=>$p->getName(),(new ReflectionFunction(D::mk()))->getParameters()));
t('refl scope', fn()=>(new ReflectionFunction(D::mk()))->getClosureScopeClass()->name);
t('refl called', fn()=>(new ReflectionFunction(D::mk()))->getClosureCalledClass()->name);
t('refl this', fn()=>(new ReflectionFunction(D::mk()))->getClosureThis());
t('is_callable name', function(){ is_callable(D::mk(), false, $n); return $n; });
t('var_dump', function(){ ob_start(); var_dump(D::mk()); return preg_replace('/#\d+/', '#N', ob_get_clean()); });
t('var_export', function(){ ob_start(); var_export(D::mk()); return preg_replace('/#\d+/', '#N', ob_get_clean()); });
t('print_r', function(){ return preg_replace('/#\d+/', '#N', print_r(D::mk(),true)); });
t('serialize', fn()=>serialize(D::mk()));
t('json', fn()=>json_encode(D::mk()));
t('pvdump', function(){ ob_start(); var_dump(E::mkpv()); return preg_replace('/#\d+/', '#N', ob_get_clean()); });
t('pv is_callable name', function(){ is_callable(E::mkpv(), false, $n); return $n; });
t('pv refl name', fn()=>(new ReflectionFunction(E::mkpv()))->getName());
t('pv refl params', fn()=>array_map(fn($p)=>$p->getName(),(new ReflectionFunction(E::mkpv()))->getParameters()));
t('call', fn()=>(D::mk())->call(new E, 1));
t('bind mk', fn()=>Closure::bind(D::mk(),null,E::class)(1));
t('bindTo mk', fn()=>(D::mk())->bindTo(new E)(1));
t('invoke', fn()=>(D::mk())->__invoke(...$N));
t('invoke2', fn()=>(D::mk())->__invoke(1,2,3));
