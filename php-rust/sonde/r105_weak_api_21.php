<?php
class X { public $r; function __construct() { $this->r = WeakReference::create($this); } function __destruct() { echo "dx\n"; } } $x = new X; var_dump($x->r->get() === $x); $x = null; echo "end\n";
