<?php
declare(strict_types=1);
interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p(string|true|null $v){ return $v; } function r($v): string|true|null { return $v; } class P { public string|true|null $q; public static string|true|null $sq; function __construct(public string|true|null $pp) {} function m(string|true|null $v): string|true|null { return $v; } }
$af = fn(string|true|null $v): string|true|null => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(null),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }
