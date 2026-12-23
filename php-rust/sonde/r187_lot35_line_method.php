<?php
function t() { echo (new Exception)->getTraceAsString(), "\n"; }
class A { function m() { t(); return $this; } static function s() { t(); } function __construct() { t(); } function __invoke() { t(); } }
$a = new
  A
  (
    1
  );
$a
  ->
  m
  (
    1
  )
  ->
  m
  (
  );
A
  ::
  s
  (
    3
  );
$a
  ?->
  m
  (
  );
$n = "m";
$a
  ->
  $n
  (
    7
  );
