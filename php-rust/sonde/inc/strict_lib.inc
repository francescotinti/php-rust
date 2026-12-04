<?php
declare(strict_types=1);
function strict_fs(float|string $x){ return $x; }
function strict_write($o,$v){ $o->fs=$v; }
function strict_ret($o):float|string{ return $o->i; }
function strict_rfs($o){ rfs($o->i); }
function strict_inner($v){ return fs($v); }
function strict_cb($cb,$v){ return $cb($v); }
class StrictP{ function __construct(public float|string $p){} function set($v){ $this->p=$v; return $this->p; } function inc(){ $this->p=1; $this->p+=1; return $this->p; } }
