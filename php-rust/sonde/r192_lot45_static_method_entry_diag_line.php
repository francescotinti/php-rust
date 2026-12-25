<?php
set_error_handler(function($n, $s, $f, $l) { echo "[$n:$s@$l]"; return true; });
class D { static function s(int ...$r) { return count($r); }
  static function t(int ...$r) {
    return count($r);
  } function i($f) { return $this->s($f) + self::t($f) + D::s($f); } }
$f = 1.0; $g = "5"; var_dump((new D)->i($f), D::s(k: $g));
