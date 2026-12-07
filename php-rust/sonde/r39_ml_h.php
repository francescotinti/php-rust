<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }
function id(...$a) { return count($a); }
function k() { try { $z = 1; } catch (Exception $e) {} return 2; }
class M { public $p = 1; function m(...$a) { return count($a); } static function s(...$a) { return count($a); } }
set_error_handler(function($n,$s,$f,$l){ echo "[$s L$l ", basename($f), "]"; return true; });

t(1, function() { return id(
  $u,
  2); });
t(2, function() { return id(1,
  2,
  $u); });
t(3, function() { $x = [
  1,
  $u,
  3]; return count($x); });
t(4, function() { $x = 'a'
  . $u
  . 'b'; return $x; });
t(5, function() { return strlen(
  $u
  ); });
t(6, function() { $o = new M; return $o
  ->m($u,
      $v); });
t(7, function() { return M::s(
  $u, [
   $v ]); });
t(8, function() { $f = fn($a) => $a
  + $u; return $f(1); });
t(9, function() { $s = <<<EOT
a
{$u}
b
EOT;
 return strlen($s); });
t(10, function() { return $u
  ?? 5; });
t(11, function() { return $u
  ?: 5; });
t(12, function() { if (
   $u
   ) { return 1; } return 0; });
t(13, function() { $x = 1 +
   $u +
   $v; return $x; });
t(14, function() { return [
   'a' => $u,
   'b' => k(),
   'c' => $v ]; });
t(15, function() { return id(k(),
   $u,
   k(),
   $v); });
t(16, function() { $a = [1];
   $b = $a[
     $u
   ] ?? 7; return $b; });
t(17, function() { return compact(
   'u'
   ); });
t(18, function() { $n = 'u'; return $$n
   . 'x'; });
t(19, function() { return @id(
   $u); });
t(20, function() { $x = $u; $y = 
   $v; $z = 
   $w; return 1; });
t(21, function() { foreach ([1] as $i) {
   $x = $u
     . $i; }
   return $x; });
t(22, function() { return match(true) {
   default =>
     $u }; });
t(23, function() { $o = new M; return $o->m(
   ...[1, $u],
   ...[$v]); });
t(24, function() { return eval('return 
  $u
  . "e";'); });
t(25, function() { $x = function() use (
   $u) { return 1; }; return $x(); });
t(26, function() { return sprintf('%s%s',
   $u,
   strtoupper(
      $v)); });
t(27, function() { echo $u,
   $v,
   "|"; return 1; });
t(28, function() { return isset($u) ? 1 :
   $u; });
t(29, function() { $x =
    $u; return
    $x; });
t(30, function() { try { $x = id(
    $u); } finally { $q = 1; } return
    $v; });
t(31, function() { return new M(
    $u) instanceof M; });
t(32, function() { static $s = 1; return $s +
    $u +
    k(); });
t(33, function() { $a = ['k' => 1]; return $a[
    'k'] + $a[
    $u] ; });
t(34, function() { $r = 0; for ($i = 0;
    $i < 1;
    $i++) { $r +=
       $u; } return $r; });
t(35, function() { return (string)
    $u . (int)
    $v; });
