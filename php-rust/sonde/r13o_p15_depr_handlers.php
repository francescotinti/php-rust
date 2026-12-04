<?php
namespace {
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," L",$e->getLine(),"\n";}}
const MSG="cm";
class Cn{const V="cv"; static $calls=0; static function mk(){self::$calls++;return "mk";}}
#[\Deprecated(MSG)] function d1($a=1){return $a;}
#[\Deprecated(Cn::V, since: "2." . "0")] function d2($a=1){return $a;}
#[\Deprecated(message: "x" . PHP_EOL)] function d3(){return 1;}
#[\Deprecated(since: "9")] function d4(...$r){return $r;}
#[\Deprecated("")] function d5(){return 1;}
#[\Deprecated] function dby(&$x){$x++;return $x;}
#[\Deprecated] function dst(){static $n=0;return ++$n;}
}
namespace App { class Deprecated{} #[Deprecated] function notd(){return 'notd';} #[\Deprecated("ns")] function isd(){return 'isd';} }
namespace Main {
use function App\{notd,isd};
function t(callable $f){return \t($f);}
class K{#[\Deprecated("km")] function m($a=1){return $a;} #[\Deprecated("ks")] static function s($a=1){return static::class;} function viaThis(){return $this->m(2);} static function viaSelf(){return self::s();} static function viaStatic(){return static::s();}}
class K2 extends K{function callParent(){return parent::m(3);}}
$h=function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;};
set_error_handler($h);
t(fn()=>\d1());
t(fn()=>\d2());
t(fn()=>\d3());
t(fn()=>\d4(1,2));
t(fn()=>\d4(a:1));
t(fn()=>\d5());
t(function(){$x=1;\dby($x);return $x;});
t(function(){$x=1;call_user_func_array('dby',[&$x]);return $x;});
t(fn()=>[\dst(),\dst()]);
t(fn()=>notd());
t(fn()=>isd());
t(fn()=>(new K)->viaThis());
t(fn()=>K2::viaSelf());
t(fn()=>K2::viaStatic());
t(fn()=>(new K2)->callParent());
set_error_handler(function($n,$s){throw new \RuntimeException("thrown:$s");});
t(fn()=>\d1());
t(fn()=>(new K)->m());
t(fn()=>K::s());
t(function(){try{\d1();}catch(\RuntimeException $e){} return \dst();});
t(function(){$g=(function(){yield 1;try{yield \d1(5);}catch(\RuntimeException $e){yield 'c';}yield 2;})();return iterator_to_array($g,false);});
t(fn()=>array_map('d1',[1]));
t(function(){$a=[2,1];usort($a,fn($x,$y)=>\d1($x<=>$y));return $a;});
$depth=0;
set_error_handler(function($n,$s)use(&$depth){if($depth++<2){echo "[re]";\d1();}echo "[h]";return true;});
t(fn()=>\d1(7));
set_error_handler(function($n,$s){echo "[h:",count(debug_backtrace())>0?'bt':'',"]";return false;});
t(fn()=>@\d1(8));
set_error_handler($h);
t(function(){$f=new \Fiber(function(){$x=\Fiber::suspend(\d1(1));return \d1($x);});$a=$f->start();$f->resume(5);return [$a,$f->getReturn()];});
t(fn()=>\d1(\d1(\d1(3))));
t(fn()=>\d1(...[4]));
t(fn()=>\d1(...['a'=>4]));
t(fn()=>(new \ReflectionMethod('Main\\K','m'))->invoke(new K,4));
t(fn()=>(new \ReflectionFunction('d2'))->getAttributes()[0]->getArguments());
t(fn()=>(new \ReflectionFunction('d2'))->getAttributes()[0]->getName());
t(fn()=>(new \ReflectionFunction('App\\notd'))->isDeprecated());
t(fn()=>error_reporting(E_ALL & ~E_USER_DEPRECATED) && \d1(9));
t(fn()=>error_reporting(E_ALL) && \d1(10));
}
