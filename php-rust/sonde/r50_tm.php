<?php
class A { public mixed $m = 1; public $u = 1; public int $i = 1; public ?int $n = 1; }
function fs(float|string &$x){ return $x; }
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
foreach (['m','u','i','n'] as $p) {
  t("d$p", function() use ($p){ $o=new A; $r=fs($o->$p); return [$r,$o->$p]; });
  t("r$p", function() use ($p){ $o=new A; $q=&$o->$p; $r=fs($q); return [$r,$o->$p]; });
  t("u$p", function() use ($p){ $o=new A; $q=&$o->$p; unset($q); $r=fs($o->$p); return [$r,$o->$p]; });
}
t('s', function(){ $o=new A; $r=fs($o->m); return [$r, $o->m]; });
t('loc', function(){ $x=1; $y=&$x; return [fs($x), $x]; });
t('arr', function(){ $o=new A; $a=[&$o->m]; return [fs($a[0]), $o->m]; });
