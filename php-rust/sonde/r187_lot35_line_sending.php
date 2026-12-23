<?php
class K{function m($a=0,$b=0){} static function s($a=0){} function __construct($a=0){}}
function f($a=0){}
function t($c){ try { $c(); } catch (Throwable $e) { echo get_class($e), ":", $e->getLine(), "|", $e->getMessage(), "\n"; } }
t(function(){ f(
  x: 1
); });
t(function(){ (new K)->m(
  x: 1
); });
t(function(){ K::s(
  x: 1
); });
t(function(){ new K(
  x: 1
); });
t(function(){ f(
  ...5
); });
t(function(){ $o = new K; $o->m(
  ...[1],
  ...["a" => 2]
); });
echo strlen
(
  $undef1
), "\n";
