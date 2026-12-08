<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.$e->getMessage();} echo $r,"\n"; }
$gnull = null; $gset = 7; $gz = 0;
t(1, fn() => [$GLOBALS['g9'] ??= 3, $GLOBALS['g9'] ??= 4, $GLOBALS['g9']]);
t(2, fn() => [$GLOBALS['gnull'] ??= 'n', $GLOBALS['gset'] ??= 'no', $GLOBALS['gz'] ??= 'no']);
t(3, fn() => [$GLOBALS['q1'] ?? 'd', isset($GLOBALS['q2']), empty($GLOBALS['q3']), $GLOBALS['q4']['k'] ?? 'd', isset($GLOBALS['q5']['k']), array_key_exists('q6', $GLOBALS)]);
t(4, function(){ unset($GLOBALS['q7']); return 1; });
t(5, fn() => [@$GLOBALS['q8'], $GLOBALS['q9'] = 5, $GLOBALS['q9']]);
t(6, function(){ $GLOBALS['q10']['a']['b'] = 1; $GLOBALS['q11'][] = 2; return [$GLOBALS['q10'], $GLOBALS['q11']]; });
t(7, function(){ $r = &$GLOBALS['q12']; $r = 4; return $GLOBALS['q12']; });
t(8, function(){ foreach ($GLOBALS['q13'] ?? [] as $v) {} return count($GLOBALS['q14'] ?? []); });
t(9, function(){ return [$GLOBALS['q15']?->x, is_null($GLOBALS['q16']), (string)$GLOBALS['q17'], $GLOBALS['q18'] . 'x']; });
t(10, function(){ $GLOBALS['q19']->p = 1; });
t(11, function(){ return $GLOBALS['q20']->p ?? 'd'; });
t(12, function(){ return [$GLOBALS['q21']->p++]; });
t(13, function(){ global $gg1; return [$gg1++, $gg1 .= 'x', $gg2]; });
echo $GLOBALS['m1'], $GLOBALS['m2'] ?? 'd', isset($GLOBALS['m3']) ? 1 : 0, "\n";
$GLOBALS['m4']++; $GLOBALS['m5'] .= 'x'; $GLOBALS['m6']['k'] += 1; var_dump($m4, $m5, $m6);
function ff() { return $GLOBALS['undefinedInFn']; } var_dump(ff());
