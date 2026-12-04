<?php  namespace {
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}
}

namespace N { const MSG='nsmsg'; 
 class A{ const M='cm'; const V='2.0';
  #[\Deprecated(message: self::M, since: self::V)] function f(){return 1;}
  #[\Deprecated(self::M.'!')] static function s(){return 2;}
  #[\Deprecated(message: MSG)] function g(){return 3;}
  #[\Deprecated(since: __CLASS__)] function h(){return 4;}
  #[\Deprecated(message: __NAMESPACE__)] function i(){return 5;}
  #[\Deprecated(message: \PHP_VERSION_ID > 1 ? 'yes':'no')] function k(){return 6;}
  #[\Deprecated(message: E::A->value)] function l(){return 7;}
 }
 class B extends A{ const M='bm'; #[\Deprecated(parent::M)] function p(){return 9;} }
 enum E:string{case A='ea'; const C='ec'; #[\Deprecated(self::C)] function m(){return 10;} }
 trait T{ #[\Deprecated(self::TM)] function tm(){return 11;} }
 class UT{use T; const TM='tm-const';}
 #[\Deprecated(MSG)] function nf(){return 12;}
 #[\Deprecated(\N\A::M)] function nf2(){return 13;}
 #[\Deprecated(UNDEF_C)] function nf3(){return 14;}
 #[\Deprecated(A::NOPE)] function nf4(){return 15;}
 #[\Deprecated(message: "a" . "b", since: "1" . "." . "2")] function nf5(){return 16;}
 #[\Deprecated("m", "s", )] function nf6(){return 17;}
 #[\Deprecated(since: "s", message: "m")] function nf7(){return 18;}
 #[\Deprecated(message: null, since: null)] function nf8(){return 19;}
 #[\Deprecated("")] function nf9(){return 20;}
 #[\Deprecated()] #[\NoDiscard] function nf11(){return 22;}
 #[\DEPRECATED("up")] function nf12(){return 23;}
 #[\Deprecated(message: __FILE__ === '' ? 'e':'f')] function nf13(){return 24;}
 #[\Deprecated(message: __LINE__ > 0 ? 'l':'z')] function nf14(){return 25;}
 #[\Deprecated(message: PHP_EOL === "\n" ? 'nl':'x')] function nf15(){return 26;}
}
namespace {
set_error_handler(function($n,$s,$f,$l){echo "[$n:$s]";return true;});
use N\A; use N\B;
t(fn()=>(new A)->f());
t(fn()=>A::s());
t(fn()=>(new A)->g());
t(fn()=>(new A)->h());
t(fn()=>(new A)->i());
t(fn()=>(new A)->k());
t(fn()=>(new A)->l());
t(fn()=>(new B)->f());
t(fn()=>B::s());
t(fn()=>(new B)->p());
t(fn()=>N\E::A->m());
t(fn()=>(new N\UT)->tm());
t(fn()=>N\nf());
t(fn()=>N\nf2());
t(fn()=>N\nf3());
t(fn()=>N\nf3());
t(fn()=>N\nf4());
t(fn()=>N\nf5());
t(fn()=>N\nf6());
t(fn()=>N\nf7());
t(fn()=>N\nf8());
t(fn()=>N\nf9());
t(fn()=>N\nf12());
t(fn()=>N\nf13());
t(fn()=>N\nf14());
t(fn()=>N\nf15());
t(fn()=>call_user_func('N\nf'));
t(fn()=>call_user_func_array([new A,'f'],[]));
t(fn()=>array_map('N\nf5',[1]));
t(fn()=>(new ReflectionFunction('N\nf5'))->getAttributes()[0]->getArguments());
t(fn()=>(new ReflectionMethod('N\A','f'))->getAttributes()[0]->getArguments());
t(fn()=>(new ReflectionFunction('N\nf5'))->getAttributes()[0]->getName());
t(fn()=>(new ReflectionFunction('N\nf5'))->isDeprecated());
t(fn()=>get_class((new ReflectionFunction('N\nf7'))->getAttributes()[0]->newInstance()));
t(fn()=>(new ReflectionFunction('N\nf7'))->getAttributes()[0]->newInstance()->message);
}
