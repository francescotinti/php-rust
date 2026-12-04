<?php
function weak_set($o,$v){$o->fs=$v;return d($o->fs);}
function weak_set_shared($o,$v){$o->fs=&$o->s;try{$o->fs=$v;}catch(TypeError $e){return "TE|".d($o->fs,$o->s);}return d($o->fs,$o->s);}
function weak_call_strict_fn($v){return sf($v);}
function weak_fn(float|string $x){return d($x);}
function weak_ret($v):float|string{return $v;}
function weak_cb($cb,$v){return $cb($v);}
class WeakCls{public float|string $fs="a"; function selfset($v){$this->fs=$v;return d($this->fs);}}
