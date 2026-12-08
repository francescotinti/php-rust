<?php
class S { function __toString(){ return 'S'; } }
class P { public $p = 'p'; public static $sp = 'sp'; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
t(1,function(){ $s='a'; $s .= new S; return $s; });
t(2,function(){ $a=['a']; $a[0] .= new S; return $a; });
t(3,function(){ $o=new P; $o->p .= new S; return $o->p; });
t(4,function(){ P::$sp .= new S; return P::$sp; });
t(5,function(){ $s='a'; $s .= new stdClass; return $s; });
t(6,function(){ $a=['a']; try { $a[0] .= new stdClass; } catch (Error $e) { echo 'E:',$e->getMessage(); } return $a; });
t(7,function(){ $o=new P; try { $o->p .= new stdClass; } catch (Error $e) { echo 'E'; } return $o->p; });
t(8,function(){ try { P::$sp .= new stdClass; } catch (Error $e) { echo 'E'; } return P::$sp; });
t(9,function(){ $a=[new stdClass]; try { foreach ($a as &$v) { $v .= '!'; } } catch (Error $e) { echo 'E'; } unset($v); return $a; });
t(10,function(){ $s = new stdClass; try { $s .= 'x'; } catch (Error $e) { echo 'E'; } return $s; });
t(11,function(){ $a=[[new stdClass]]; try { $a[0][0] .= 'x'; } catch (Error $e) { echo 'E'; } return $a; });
t(12,function(){ $s='a'; $f = function(){}; try { $s .= $f; } catch (Error $e) { echo 'E:',$e->getMessage(); } return $s; });
t(13,function(){ $s = new S; $s .= 'x'; return $s; });
t(14,function(){ global $g; $g = 'g'; try { $g .= new stdClass; } catch (Error $e) { echo 'E'; } return $g; });
t(15,function(){ $x = 'a' . new stdClass; return $x; });
t(16,function(){ return implode(',', [new stdClass]); });
t(17,function(){ return strlen(new stdClass); });
t(18,function(){ return 'x' <=> new stdClass; });
t(19,function(){ $a = ['k'=>1]; return $a[new stdClass] ?? 'd'; });
t(20,function(){ echo new stdClass; });
t(21,function(){ return (string)new stdClass; });
t(22,function(){ return "a{$GLOBALS['zz']}" . str_repeat(new stdClass, 2); });
t(23,function(){ return in_array('x', [new stdClass]); });
t(24,function(){ return sprintf('%s', new stdClass); });
t(25,function(){ return str_replace('a', new stdClass, 'aa'); });
