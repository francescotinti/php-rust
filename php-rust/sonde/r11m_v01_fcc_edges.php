<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class F{ public $id='F';
 static function chk($a=1,$b=2){return [static::class,$a,$b];}
 function inst($a=1,$b=2){return [$this->id,static::class,$a,$b];}
 function __call($n,$a){return [$n,$a,$this->id];}
 static function __callStatic($n,$a){return ['S'.$n,$a,static::class];}
 function mkS(){return static::chk(...);} function mkSelf(){return self::chk(...);} function mkI(){return $this->inst(...);}
 function gen($a=1,$b=2){yield [$this->id,$a,$b];}
 function &refm(array &$arr,$k='k'){return $arr[$k];}
 function vari($a,...$r){return [$a,$r];}
 function byref(&$a,$b=1){$a.=$b;return $a;}
}
class F2 extends F{ public $id='F2'; function inst($a=1,$b=2){return ['F2inst',parent::inst($a,$b)];} }
function ff($a=1,$b=2){static $n=0;$n++;return [$n,$a,$b];}
t(function(){$o=new F2;$f=$o->chk(...);return [$f(...['b'=>5]),call_user_func_array($f,['b'=>6])];});
t(function(){$f=F2::chk(...);return [$f(...['b'=>5]),call_user_func_array($f,['b'=>6])];});
t(function(){$o=new F2;$f=$o->mkS();$g=$o->mkSelf();return [$f(...['b'=>5]),call_user_func_array($g,['b'=>6])];});
t(function(){$o=new F2;$f=$o->mkI();return [$f(...['b'=>5]),call_user_func_array($f,['b'=>6,'a'=>0])];});
t(function(){$o=new F2;$f=$o->inst(...);$o->id='changed';return call_user_func_array($f,['b'=>6]);});
t(function(){$o=new F2;$f=$o->undefined(...);return [$f(...['b'=>5]),call_user_func_array($f,['b'=>6,'a'=>0]),call_user_func_array($f,[1,'z'=>2])];});
t(function(){$f=F2::undef(...);return [$f(...['b'=>5]),call_user_func_array($f,['b'=>6,'a'=>0])];});
t(function(){$o=new F2;$f=$o->gen(...);return [$f(...['b'=>5])->current(),call_user_func_array($f,['b'=>6])->current()];});
t(function(){$o=new F;$f=$o->refm(...);$arr=['k'=>1,'j'=>2];$r=call_user_func_array($f,['arr'=>&$arr,'k'=>'j']);return [$r,$arr];});
t(function(){$o=new F;$f=$o->vari(...);return [$f(...['a'=>1,'x'=>2]),call_user_func_array($f,[1,2,'y'=>3]),call_user_func_array($f,['z'=>3,'a'=>0])];});
t(function(){$o=new F;$f=$o->byref(...);$x='s';$r=call_user_func_array($f,['a'=>&$x,'b'=>'!']);$r2=call_user_func_array($f,['b'=>'?','a'=>&$x]);return [$r,$r2,$x];});
t(function(){$o=new F;$f=$o->byref(...);$x='s';$r=call_user_func_array($f,['a'=>$x]);return [$r,$x,e()];});
t(function(){$f=ff(...);$g=ff(...);return [$f(...['b'=>1]),call_user_func_array($g,['a'=>0]),ff(b:3),call_user_func_array('ff',['b'=>4])];});
t(function(){$f=Closure::fromCallable('ff');$g=Closure::fromCallable([new F2,'inst']);$h=Closure::fromCallable('F2::chk');$i=Closure::fromCallable([new F,'nope']);return [call_user_func_array($f,['b'=>9])[2],call_user_func_array($g,['b'=>9]),$h(...['a'=>7]),call_user_func_array($i,['q'=>1])];});
t(function(){$f=(new F2)->inst(...);$b=Closure::bind($f,new F2,F2::class);return call_user_func_array($b,['b'=>3]);});
t(function(){$f=(new F2)->inst(...);$g=$f->bindTo(new F2);return $g===null?'null':call_user_func_array($g,['b'=>3]);});
t(function(){$f=ff(...);$r=new ReflectionFunction($f);return [$r->getName(),$r->invoke(5)[1],$r->invokeArgs([6,7])[2],$r->getNumberOfParameters()];});
t(function(){$f=(new F)->inst(...);$g=$f(...);$h=$g->__invoke(...);return [call_user_func_array($g,['b'=>1]),call_user_func_array($h,['b'=>2])];});
t(function(){$f=strtoupper(...);$g=array_sum(...);$h=F::chk(...);return [array_map($f,['a']),$g(...[[1,2]]),call_user_func_array($f,['string'=>'x']),call_user_func_array($g,['array'=>[1,2]]),array_map($h,[1],[2])];});
t(function(){$m=['a'=>fn($x='X',$y='Y')=>"$x$y",'b'=>ff(...),'c'=>[new F,'inst'],'d'=>'F::chk','e'=>new class{function __invoke($x=1,$y=2){return "$x$y";}}];$r=[];foreach($m as $k=>$f){$r[$k]=call_user_func_array($f,$k=='a'||$k=='e'?['y'=>0]:['b'=>0]);}return $r;});
t(function(){$m=['a'=>fn($x='X',$y='Y')=>"$x$y",'b'=>ff(...),'c'=>[new F,'inst'],'d'=>'F::chk','e'=>new class{function __invoke($x=1,$y=2){return "$x$y";}}];$r=[];foreach($m as $k=>$f){$r[$k]=$f(...($k=='a'||$k=='e'?['y'=>0]:['b'=>0]));}return $r;});
t(function(){$m=[fn($x='X',$y='Y')=>"$x$y",ff(...),[new F,'inst'],'F::chk'];$r=[];foreach($m as $f){for($i=0;$i<3;$i++){$r[]=json_encode($i%2?$f(...['a'=>$i]):$f($i));}}return count(array_unique($r));});
t(function(){$r=[];for($i=0;$i<5;$i++){$args=$i%2?['b'=>$i]:[$i];$r[]=ff(...$args)[1].F::chk(...$args)[2].(new F)->inst(...$args)[2];}return $r;});
t(function(){$r=[];$fs=['ff','F::chk'];for($i=0;$i<6;$i++){$f=$fs[$i%2];$r[]=$i%3?$f(...['b'=>$i])[2]:$f($i)[1]??0;}return $r;});
t(fn()=>e());

