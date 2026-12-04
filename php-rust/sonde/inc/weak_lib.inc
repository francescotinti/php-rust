<?php
function weak_fs(float|string $x){ return $x; }
function weak_call_strict_cb($cb,$v){ return $cb($v); }
function weak_write($o,$v){ $o->fs=$v; }
function weak_ret($o):float|string{ return $o->i; }
function weak_rfs($o){ rfs($o->i); }
class WeakP{ function __construct(public float|string $p){} function m(float|string $x):float|string{ return $x; } }
function weak_cls_new($v){ return new WeakP($v); }
