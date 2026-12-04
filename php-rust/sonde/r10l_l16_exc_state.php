<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
class Obj{public function __construct(public $n){} function __destruct(){$GLOBALS['E'][]="[d{$this->n}]";}}
function f($a,$b=2){return "f:$a:$b";}
function req($a,$b,$c){return "req";}
function ty(int $a,Obj $o){return "ty";}
function th($a){throw new LogicException("th$a");}
class X{ function m($a,$b){return "m";} static function s($a){return "s";} function __invoke($a){return "i";} }
t(function(){try{call_user_func_array('f',['z'=>new Obj(1)]);}catch(Error $e){$m=$e->getMessage();}return [$m,f(1),e()];});
t(function(){try{call_user_func_array('f',[new Obj(2),'a'=>new Obj(3)]);}catch(Error $e){$m=$e->getMessage();}return [$m,f(1)];});
t(function(){try{call_user_func_array('req',['b'=>1]);}catch(Error $e){$m=get_class($e).$e->getMessage();}return [$m,f(1)];});
t(function(){try{call_user_func_array('req',['a'=>1]);}catch(Error $e){$m=get_class($e).preg_replace('/ passed.*/','',$e->getMessage());}return [$m,f(1)];});
t(function(){try{call_user_func_array('req',['a'=>1,'b'=>2]);}catch(Error $e){$m=get_class($e).preg_replace('/ passed.*/','',$e->getMessage());}return [$m,f(1)];});
t(function(){try{call_user_func_array('req',['c'=>1]);}catch(Error $e){$m=get_class($e).$e->getMessage();}return [$m,f(1)];});
t(function(){try{call_user_func_array('req',['a'=>1,'c'=>1]);}catch(Error $e){$m=get_class($e).$e->getMessage();}return [$m,f(1)];});
t(function(){try{call_user_func_array('ty',['o'=>new Obj(4),'a'=>'x']);}catch(Error $e){$m=get_class($e).$e->getMessage();}return [$m,f(1)];});
t(function(){try{call_user_func_array('ty',['a'=>1,'o'=>5]);}catch(Error $e){$m=get_class($e).$e->getMessage();}return [$m,f(1)];});
t(function(){try{call_user_func_array('th',['a'=>1]);}catch(Exception $e){$m=get_class($e).$e->getMessage().count($e->getTrace());}return [$m,f(1)];});
t(function(){try{call_user_func_array('th',['a'=>1]);}catch(Exception $e){return array_map(fn($f)=>$f['function'],$e->getTrace());}});
t(function(){try{$g='th';$g(...['a'=>1]);}catch(Exception $e){return array_map(fn($f)=>$f['function'],$e->getTrace());}});
t(function(){try{call_user_func_array('th',['a'=>1]);}catch(Exception $e){return $e->getTrace()[0]['args']??'noargs';}});
t(function(){$r=[];for($i=0;$i<5;$i++){try{$r[]=call_user_func_array('f',$i%2?['a'=>$i]:['zz'=>$i]);}catch(Error $e){$r[]='E';}}return $r;});
t(function(){$r=[];for($i=0;$i<5;$i++){try{$g='f';$r[]=$g(...($i%2?['a'=>$i]:['zz'=>$i]));}catch(Error $e){$r[]='E';}}return $r;});
t(function(){$r=[];foreach([['a'=>1,'b'=>2],['b'=>1],['a'=>1,'a2'=>2],[1,'a'=>2]] as $p){try{$r[]=call_user_func_array([new X,'m'],$p);}catch(Error $e){$r[]=get_class($e).':'.preg_replace('/ passed.*/','',$e->getMessage());}}return $r;});
t(function(){$r=[];foreach([['a'=>1],['b'=>1],[1,'a'=>2],[]] as $p){try{$r[]=call_user_func_array('X::s',$p);}catch(Error $e){$r[]=get_class($e).':'.preg_replace('/ passed.*/','',$e->getMessage());}}return $r;});
t(function(){$r=[];foreach([['a'=>1],['b'=>1],[1,'a'=>2],[]] as $p){try{$r[]=call_user_func_array(new X,$p);}catch(Error $e){$r[]=get_class($e).':'.preg_replace('/ passed.*/','',$e->getMessage());}}return $r;});
t(function(){$x=1+call_user_func_array('f',['a'=>1])[0]<=>2;try{$y=[1,2,call_user_func_array('f',['q'=>1])];}catch(Error $e){$y='E';}return [$x,$y,f(3)];});
t(function(){try{return f(1).call_user_func_array('f',['q'=>1]).f(2);}catch(Error $e){return f(3).f(4);}});
t(function(){$a=[];try{$a[f(1)][call_user_func_array('f',['q'=>1])]=f(2);}catch(Error $e){}return [$a,f(5)];});
t(function(){try{return call_user_func_array('f',['a'=>call_user_func_array('f',['q'=>1])]);}catch(Error $e){return call_user_func_array('f',['a'=>call_user_func_array('f',['b'=>1,'a'=>0])]);}});
t(function(){$g=(function(){try{yield call_user_func_array('f',['q'=>1]);}catch(Error $e){yield 'c';}yield call_user_func_array('f',['a'=>'g']);})();return iterator_to_array($g,false);});
t(function(){try{call_user_func_array(function($a){throw new Exception('in');},['a'=>new Obj(7)]);}catch(Exception $e){$m=$e->getMessage();}unset($e);return [$m,e()];});
t(function(){try{call_user_func_array('f',['a'=>1,'b'=>2,'c'=>3]);}catch(Error $e){}try{call_user_func_array('f',new stdClass);}catch(TypeError $e){return f(1);} });
t(fn()=>call_user_func_array('f','x'));
t(fn()=>call_user_func_array('f'));
t(fn()=>call_user_func_array('f',['a'=>1],3));
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{$x=1;call_user_func_array(function(&$a,$b=1){$a++;},['a'=>$x]);$r='noexc';}catch(ErrorException $e){$r=$e->getMessage();}restore_error_handler();return [$r,$x,f(1)];});
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{$x=1;call_user_func_array(function(&$a,$b=1){$a++;},[$x,'b'=>2]);$r='noexc';}catch(ErrorException $e){$r=$e->getMessage();}restore_error_handler();return [$r,$x,f(1)];});
