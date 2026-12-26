<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $o = new Fiber(function () { $i = new Fiber(function () { $x = new D(1); Fiber::suspend(); echo "inner "; }); $i->start(); gc_collect_cycles(); Fiber::suspend(); $i->resume(); }); $o->start(); gc_collect_cycles(); echo "main "; $o->resume(); echo "end";
