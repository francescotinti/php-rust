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

$i=0;
foreach ($all as $b) {
  $i++;
  // error_reporting masks
  t("$b.1", function() use($b){ $old = error_reporting(0); $r = $b(); error_reporting($old); return [$r, error_get_last()['message'] ?? null]; });
  error_clear_last();
  t("$b.2", function() use($b){ $old = error_reporting(E_ALL & ~E_WARNING); $r = $b(); error_reporting($old); return $r; });
  t("$b.3", function() use($b){ set_error_handler(fn($n,$s)=> print("[only-dep]"), E_DEPRECATED); $r = @$b(); restore_error_handler(); return $r; });
  t("$b.4", function() use($b){ set_error_handler(function($n,$s){ echo "[er=",error_reporting(),"]"; return true; }); $r = [@$b(), $b()]; restore_error_handler(); return $r; });
  // handler is a bound method
  t("$b.5", function() use($b){ $a = new A; set_error_handler([$a,'h']); $b(); echo "-"; $b(); restore_error_handler(); return $a->n; });
  t("$b.6", function() use($b){ $a = new A; set_error_handler($a->h(...)); $b(); echo "-"; $b(); restore_error_handler(); return $a->n; });
  t("$b.7", function() use($b){ $a = new A; set_error_handler(Closure::bind(function($n,$s){ $this->n += 10; echo "[b]"; return true; }, $a, A::class)); $b(); restore_error_handler(); return $a->n; });
  // handler restores / replaces itself
  t("$b.8", function() use($b){ set_error_handler(function($n,$s){ echo "[h1]"; restore_error_handler(); return true; }); $b(); echo "-"; $r = @$b(); return $r; });
  t("$b.9", function() use($b){ set_error_handler(function($n,$s){ echo "[h1]"; set_error_handler(function(){ echo "[h2]"; return true; }); return true; }); $b(); echo "-"; $b(); restore_error_handler(); restore_error_handler(); return 1; });
  // re-entrancy: the handler binds
  t("$b.10", function() use($b){ $d=0; set_error_handler(function($n,$s) use($b,&$d){ echo "[h$d]"; if ($d++ < 2) { $r = @$b(); echo "(r)"; } return true; }); $b(); restore_error_handler(); return $d; });
  // handler returns non-bool / null / 0 / string
  t("$b.11", function() use($b){ set_error_handler(function($n,$s){ echo "[null]"; }); $r = @$b(); restore_error_handler(); return $r; });
  t("$b.12", function() use($b){ set_error_handler(function($n,$s){ echo "[str]"; return 'x'; }); $r = $b(); restore_error_handler(); return $r; });
  // handler throws non-ErrorException, finally around
  t("$b.13", function() use($b){ set_error_handler(function($n,$s){ throw new LogicException('L:'.substr($s,0,12)); }); try { $b(); return 'no'; } catch (LogicException $e) { return $e->getMessage(); } finally { restore_error_handler(); echo "F"; } });
  t("$b.14", function() use($b){ set_error_handler(function($n,$s){ throw new LogicException('L'); }); try { try { $b(); } finally { echo "f1"; } } catch (LogicException $e) { echo "c"; } restore_error_handler(); return $b === 'zz' ? 0 : 'after'; });
  t("$b.15", function() use($b){ set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); }); try { $b(); } catch (ErrorException $e) { $tr = $e->getTrace(); restore_error_handler(); return [basename($e->getFile()), $e->getSeverity(), $e->getPrevious()]; } });
  // handler args
  t("$b.16", function() use($b){ set_error_handler(function(...$a){ echo "[", count($a), ":", $a[0], ":", basename($a[2]), "]"; return true; }); $b(); restore_error_handler(); return 1; });
  t("$b.17", function() use($b){ set_error_handler(function($n,$s){ echo "[W]"; return true; }, E_WARNING); $b(); restore_error_handler(); set_error_handler(function($n,$s){ echo "[N]"; return true; }, E_NOTICE|E_DEPRECATED); $r = @$b(); restore_error_handler(); return $r; });
  // exceptions thrown and state after
  t("$b.18", function() use($b){ set_error_handler(function($n,$s){ throw new ErrorException('E'); }); $n=0; for($j=0;$j<3;$j++){ try { $b(); } catch (ErrorException $e) { $n++; } } restore_error_handler(); return [$n, @$b()]; });
  t("$b.19", function() use($b){ $g = (function() use($b){ set_error_handler(function($n,$s){ throw new ErrorException('G'); }); try { yield $b(); } catch (ErrorException $e) { yield 'caught-in-gen'; } finally { restore_error_handler(); } })(); return iterator_to_array($g); });
  t("$b.20", function() use($b){ set_error_handler(function($n,$s){ throw new ErrorException('M'); }); try { return array_map(fn($x)=> $b(), [1,2]); } catch (ErrorException $e) { return 'caught-outside-map'; } finally { restore_error_handler(); } });
}
