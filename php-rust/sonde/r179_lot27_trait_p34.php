<?php
trait T { public $a = 1; }
$o = new class { use T;
 public $a = 2; };
