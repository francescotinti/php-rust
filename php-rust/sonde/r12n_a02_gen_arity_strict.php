<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}

function g2(int $a,float|string $b){yield [$a,$b];}
function g1(float|string $a, int ...$r){yield [$a,$r];}
class K{ function __construct(public $it=null){}
 static function mk(int $a,$b){yield $a;} function gm(self|float $a,$b){yield $a;} 
 private function pg($a,$b){yield 1;} function viaPriv(){return $this->pg(1);} function fcc(){return $this->pg(...);} }
interface I{function ig($a,$b);} class Im implements I{function ig($a,$b){yield 1;}}
abstract class Ab{abstract function ag($a,$b); function run(){return $this->ag(1);}} class Ac extends Ab{function ag($a,$b){yield 1;}}
trait T{function tg($a,$b){yield 1;} static function ts($a,$b){yield 1;}} class UT{use T;}
enum E{case A; static function eg($a,$b){yield 1;} function em($a,$b){yield 1;}}
t(fn()=>g2(1));
t(fn()=>g2(a:1));
t(fn()=>g2(b:1));
t(fn()=>d(iterator_to_array(g2(b:1,a:2))));
t(fn()=>d(iterator_to_array(g2(1,2))));
t(fn()=>d(iterator_to_array(g1(1))));
t(fn()=>d(iterator_to_array(g1(1,2,3))));
t(fn()=>g1());
t(fn()=>g1(...[]));
t(fn()=>g1(...['r'=>1]));
t(fn()=>K::mk(1));
t(fn()=>K::mk(b:1));
t(fn()=>(new K)->gm(1));
t(fn()=>d(iterator_to_array((new K)->gm(1,2))));
t(fn()=>(new K)->viaPriv());
t(fn()=>((new K)->fcc())(1));
t(fn()=>call_user_func_array((new K)->fcc(),['a'=>1]));
t(fn()=>call_user_func_array((new K)->fcc(),['b'=>1]));
t(fn()=>(new Im)->ig(1));
t(fn()=>(new Ac)->run());
t(fn()=>(new UT)->tg(1));
t(fn()=>UT::ts(1));
t(fn()=>E::eg(1));
t(fn()=>E::A->em(1));
t(fn()=>call_user_func_array([E::A,'em'],['a'=>1]));
t(fn()=>call_user_func_array('E::eg',['b'=>1]));
t(fn()=>new K(K::mk(1)));
t(fn()=>g2("x"));
t(fn()=>g2("x",1));
t(fn()=>g2(1,[]));
t(function(){$g=g2(1,2);$g->next();return $g->valid();});
t(function(){$f='g2';return $f(1);});
t(function(){$f='K::mk';return $f(1);});
t(function(){$f=[new K,'gm'];return $f(1);});
t(function(){$f=[new K,'gm'];return $f(...['b'=>1]);});
t(function(){$f=[new K,'gm'];return d(iterator_to_array($f(...['b'=>1,'a'=>2])));});
t(fn()=>iterator_to_array((function(){yield from g2(1);})()));
t(fn()=>iterator_to_array((function(){try{yield from g2(1);}catch(ArgumentCountError $e){yield "c";}})()));
t(fn()=>array_map(fn($g)=>iterator_to_array($g),[g1(1.5)]));
t(fn()=>iterator_apply(new ArrayIterator([1]),'g2',[1]));
