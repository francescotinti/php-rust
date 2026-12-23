<?php
declare(strict_types=1);
interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p((X&Y)|string|false $v){ return $v; } function r($v): (X&Y)|string|false { return $v; } class P { public (X&Y)|string|false $q; public static (X&Y)|string|false $sq; function __construct(public (X&Y)|string|false $pp) {} function m((X&Y)|string|false $v): (X&Y)|string|false { return $v; } }
$af = fn((X&Y)|string|false $v): (X&Y)|string|false => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(false),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }
