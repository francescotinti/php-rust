<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }

class A { public $n=0; function m(){ return 1; } static function s(){ return 2; } function h($no,$s,$f,$l){ $this->n++; echo "[A::h {$this->n}:",substr($s,0,20),"]"; return true; } }
function bs(){ $c = static function(){}; return $c->bindTo(new A) === null; }
function bm(){ return (new A)->m(...)->bindTo(null) === null; }
function bi(){ return (function(){})->bindTo(null, 'ArrayObject') === null; }
function bf(){ return A::s(...)->bindTo(new A) === null; }
function bc(){ return (new A)->m(...)->call(new stdClass) === null; }
function br(){ return (new A)->m(...)->bindTo(new A, 'stdClass') === null; }
$all = ['bs','bm','bi','bf','bc','br'];

foreach ($all as $b) {
  t("$b.1", function() use($b){ ini_set('html_errors','1'); $r = $b(); ini_set('html_errors','0'); return $r; });
  t("$b.2", function() use($b){ ini_set('display_errors','0'); $r = $b(); ini_set('display_errors','1'); return [$r, error_get_last()['type'] ?? null]; });
  t("$b.3", function() use($b){ ini_set('error_prepend_string','<<'); ini_set('error_append_string','>>'); $r = $b(); ini_set('error_prepend_string',''); ini_set('error_append_string',''); return $r; });
  t("$b.4", function() use($b){ echo "A"; $r = $b(); echo "B"; return $r; });
  t("$b.5", function() use($b){ ob_start(); echo "A"; $r = $b(); echo "B"; $o = ob_get_clean(); return [strlen($o) > 10, substr($o,0,1), substr($o,-1)]; });
  t("$b.6", function() use($b){ return [$b(), $b()]; });
  t("$b.7", function() use($b){ $r = @$b(); return [$r, substr(error_get_last()['message'] ?? '', 0, 20), basename(error_get_last()['file'] ?? '')]; });
}
