<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }

class A { function m(){ return 1; } function __toString(){ return 'A'; } }
#[\Deprecated('old')] function dep(){ return 1; }
function bm(){ return (new A)->m(...)->bindTo(null) === null; }
function bs(){ $c = static function(){}; return $c->bindTo(new A) === null; }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:",substr($s,0,22),"]"; return true; });
foreach (['bm','bs'] as $b) {
t("$b.1", function() use($b){ $x = "5 apples" + 1; return $b(); });
t("$b.2", function() use($b){ $x = "abc" * 1 ?? 0; return 1; });
t("$b.3", function() use($b){ $x = (string)[1]; return $b(); });
t("$b.4", function() use($b){ $x = "a" . [1]; return $b(); });
t("$b.5", function() use($b){ $a = []; $x = $a['k']; return $b(); });
t("$b.6", function() use($b){ $x = $undef; return $b(); });
t("$b.7", function() use($b){ $o = new stdClass; $x = $o->nope; return $b(); });
t("$b.8", function() use($b){ $x = dep(); return $b(); });
t("$b.9", function() use($b){ $x = 1 % 1.5 + intdiv(5, 2); $y = (int)"1e1000"; return $b(); });
t("$b.10", function() use($b){ $s = 'abc'; $x = $s[10] ?? 'd'; $y = @$s[10]; return $b(); });
t("$b.11", function() use($b){ $s = 'abc'; try { $x = $s[10]; } catch (Error $e) {} return $b(); });
t("$b.12", function() use($b){ $x = null; $y = $x['k']; $z = $x->p ?? 1; return $b(); });
t("$b.13", function() use($b){ $x = 5; $y = $x['k']; return $b(); });
t("$b.14", function() use($b){ $x = 1.5; $a = [1,2]; $y = $a[$x]; return $b(); });
t("$b.15", function() use($b){ $x = "12abc"; $x++; $y = -"3x"; return $b(); });
t("$b.16", function() use($b){ $x = null; $x++; $x--; $n = null; $y = $n + 1; return $b(); });
t("$b.17", function() use($b){ $x = strlen(null ?? ''); $y = str_repeat('a', "2x"); return $b(); });
t("$b.18", function() use($b){ $x = [1] == 1; $y = "abc" == 0; $z = "1" + "1"; $w = 07 + "0x1A"; return $b(); });
t("$b.19", function() use($b){ $x = constant('A::NOPE') ?? 1; return $b(); });
t("$b.20", function() use($b){ $a = [1,2,3]; [$p, $q, $r, $s2] = $a; return $b(); });
t("$b.21", function() use($b){ $x = "5 apples" + 1; echo "."; return $b(); });
t("$b.22", function() use($b){ if ("5 apples" + 1 > 2) { return $b(); } return 'no'; });
t("$b.23", function() use($b){ return ["5 apples" + 1 > 2 ? $b() : 0, $b()]; });
t("$b.24", function() use($b){ $x = 10 << "1 bit"; $y = "3 a" ** 2; $z = "9 z" / 3; return $b(); });
t("$b.25", function() use($b){ $x = "5 apples" + 1; return (function(){})->bindTo(null, 'ArrayObject') === null; });
t("$b.26", function() use($b){ $x = "5 apples" + 1; return (new A)->m(...)->call(new stdClass) === null; });
t("$b.27", function() use($b){ $x = "5 apples" + 1; return Closure::bind(A::m(...) ?? null, null) === null; });
}
