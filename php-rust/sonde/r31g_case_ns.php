<?php
namespace App\Sub;
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class Foo { function InstM(){return 'i';} static function StatM(){return 's';} private function PrivM(){return 'p';} protected static function ProtS(){return 'ps';}
  function mk($w){ return match($w){ 1=>self::INSTM(...), 2=>static::statm(...), 3=>self::PRIVM(...), 4=>$this->instm(...), 5=>FOO::InstM(...), 6=>\app\sub\foo::STATM(...), 7=>namespace\Foo::statm(...) }; } 
  static function smk($w){ return match($w){ 1=>self::INSTM(...), 2=>static::statm(...), 3=>self::PRIVM(...), 4=>self::NOPE(...), 5=>static::prots(...) }; } }
class Bar extends Foo {}
$anon = new class extends Foo { function q(){ return parent::mk(1); } };
foreach([1,2,3,4,5,6,7] as $w){ t("mk$w", fn()=>(new Foo)->mk($w)()); t("bmk$w", fn()=>(new Bar)->mk($w)()); t("amk$w", fn()=>$anon->mk($w)()); }
foreach([1,2,3,4,5] as $w){ t("smk$w", fn()=>Foo::smk($w)()); t("bsmk$w", fn()=>Bar::smk($w)()); }
t('g1', fn()=>FOO::INSTM(...));
t('g2', fn()=>foo::privm(...));
t('g3', fn()=>Foo::PROTS(...));
t('g4', fn()=>\Closure::fromCallable('App\Sub\FOO::INSTM'));
t('g5', fn()=>\Closure::fromCallable(['app\sub\foo','PRIVM']));
t('g6', fn()=>\Closure::fromCallable('\App\Sub\Foo::prots'));
t('g7', fn()=>\Closure::fromCallable('App\Sub\Foo::NOPE'));
t('g8', fn()=>\Closure::fromCallable([new Foo,'NOPE']));
t('g9', fn()=>\Closure::fromCallable([new Foo,'PRIVM']));
t('g10', fn()=>(new Foo)->PRIVM(...));
t('g11', fn()=>(new Foo)->PROTS(...));
t('g12', fn()=>(new \ReflectionFunction((new Foo)->INSTM(...)))->getName());
t('g13', fn()=>(new \ReflectionFunction(Foo::STATM(...)))->getName());
t('g14', fn()=>'\App\Sub\Foo::statm'(...)());
t('g15', fn()=>'App\Sub\Foo::instm'(...));
t('g16', fn()=>'Foo::statm'(...));
t('g17', fn()=>[$anon,'PRIVM'](...));
t('g18', fn()=>$anon::INSTM(...));
t('g19', fn()=>$anon::statm(...)());
t('g20', fn()=>$anon->q()());
$cn = 'App\Sub\Bar';
t('g21', fn()=>$cn::statm(...)());
t('g22', fn()=>$cn::instm(...));
t('g23', fn()=>$cn::privm(...));
t('g24', fn()=>(new $cn)::instm(...));
