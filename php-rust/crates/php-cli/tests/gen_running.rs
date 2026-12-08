//! S-195 p.65 — a generator asked for something while it runs (from an error handler, from itself). Expected output =
//! PHP 8.5.7 on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn a_running_generator_asked_from_an_error_handler() {
    let script = r##"function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
$G = null; $M = null;
set_error_handler(function($n,$s) { global $G, $M; echo "[h]"; if ($M) { $m = $M; $M = null; try { $r = $m($G); echo "ok:", json_encode($r); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(); } } return true; });
function g1(){ yield 1; echo $u; yield 2; return 9; }
foreach (['current','key','next','valid','rewind','getReturn'] as $m) t($m, function() use ($m) { global $G, $M; $G = g1(); $G->current(); $M = fn($g) => $g->$m(); $G->next(); return [$G->valid(), $G->current()]; });
t('send', function() { global $G, $M; $G = g1(); $G->current(); $M = fn($g) => $g->send(5); $G->next(); return [$G->valid(), $G->current()]; });
t('throw', function() { global $G, $M; $G = g1(); $G->current(); $M = fn($g) => $g->throw(new Exception('x')); $G->next(); return [$G->valid(), $G->current()]; });
t('foreach', function() { global $G, $M; $G = g1(); $G->current(); $M = function($g) { foreach ($g as $v) { echo "v$v"; } }; $G->next(); return [$G->valid(), $G->current()]; });
t('yf', function() { global $G, $M; $G = g1(); $G->current(); $M = function($g) { $h = (function() use ($g) { yield from $g; })(); return $h->current(); }; $G->next(); return [$G->valid(), $G->current()]; });
t('first', function() { global $G, $M; $G = (function(){ echo $u; yield 1; })(); $M = fn($g) => $g->current(); return $G->current(); });
t('first-next', function() { global $G, $M; $G = (function(){ echo $u; yield 1; })(); $M = fn($g) => $g->next(); return $G->current(); });
t('self', function() { $g = (function() use (&$g) { yield 1; yield $g->current(); yield $g->valid(); try { $g->next(); } catch (Error $e) { yield $e->getMessage(); } try { $g->send(1); } catch (Error $e) { yield $e->getMessage(); } try { $g->throw(new Exception); } catch (Error $e) { yield $e->getMessage(); } try { $g->rewind(); yield 'rw-ok'; } catch (Throwable $e) { yield $e->getMessage(); } try { foreach ($g as $x) {} } catch (Throwable $e) { yield $e->getMessage(); } })(); return iterator_to_array($g, false); });
t('ret', function() { global $G, $M; $G = (function(){ yield 1; return $u; })(); $G->current(); $M = fn($g) => [$g->valid(), $g->getReturn()]; $G->next(); return [$G->valid(), $G->getReturn()]; });
t('destroy', function() { global $G, $M; $G = (function(){ try { yield 1; echo $u; yield 2; } finally { echo "[fin]"; } })(); $G->current(); $M = function($g) { global $G; $G = null; return 'unset'; }; $G->next(); return isset($G); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#current [h]ok:1[true,2]
#key [h]ok:0[true,2]
#next [h]Error:Cannot resume an already running generator[true,2]
#valid [h]ok:true[true,2]
#rewind [h]Exception:Cannot rewind a generator that was already run[true,2]
#getReturn [h]Exception:Cannot get return value of a generator that hasn't returned[true,2]
#send [h]Error:Cannot resume an already running generator[true,2]
#throw [h]Error:Cannot resume an already running generator[true,2]
#foreach [h]Exception:Cannot rewind a generator that was already run[true,2]
#yf [h]Error:Cannot resume an already running generator[true,2]
#first [h]Error:Cannot resume an already running generator1
#first-next [h]Error:Cannot resume an already running generator1
#self [1,1,true,"Cannot resume an already running generator","Cannot resume an already running generator","Cannot resume an already running generator","Cannot rewind a generator that was already run","Cannot rewind a generator that was already run"]
#ret [h]Exception:Cannot get return value of a generator that hasn't returned[false,null]
#destroy [h]ok:"unset"[fin]false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn yield_from_a_running_generator_and_return_diagnostics() {
    let script = r##"function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t('self-yf', function(){ $g = (function() use (&$g) { yield 1; yield from $g; })(); return iterator_to_array($g, false); });
t('self-yf-first', function(){ $g = (function() use (&$g) { yield from $g; })(); return iterator_to_array($g, false); });
set_error_handler(function($n,$s,$f,$l){ $bt = debug_backtrace(); echo "[", $s, "@", $l, "/", $bt[1]['function'] ?? '-', "]"; return true; });
function ga(){ yield $u; yield 2; return $r; }
function drv(){ $g = ga(); $o = []; foreach ($g as $k => $v) { $o[] = [$k, $v]; } $o[] = $g->getReturn(); return $o; }
t('plain', 'drv');
t('throwh', function(){ set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $g = ga(); $g->current(); } catch (ErrorException $e) { echo "caught:", $e->getMessage(), '/', $e->getTrace()[0]['function'] ?? '-'; } $r = [$g->valid()]; restore_error_handler(); return $r; });
t('throwret', function(){ $g = (function(){ yield 1; return $zz; })(); $g->current(); set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $g->next(); } catch (ErrorException $e) { echo "caught:", $e->getMessage(); } restore_error_handler(); try { return [$g->valid(), $g->getReturn()]; } catch (Exception $e) { return $e->getMessage(); } });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#self-yf Error:Impossible to yield from the Generator being currently run
#self-yf-first Error:Impossible to yield from the Generator being currently run
#plain [Undefined variable $u@5/ga][Undefined variable $r@5/ga][[0,null],[1,2],null]
#throwh caught:Undefined variable $u/{closure:{closure:Command line code:8}:8}[false]
#throwret caught:Undefined variable $zz[false,null]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
