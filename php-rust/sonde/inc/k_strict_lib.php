<?php
declare(strict_types=1);
class SLib { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public ?SLib $o=null;
 function sw($v){ $this->fs=$v; $this->af=$v; return 1; } function sws($v){ $this->s=$v; }
 function swn($v){ $this->o->fs=$v; $this->o->af=$v; } function swns($v){ $this->o->s=$v; } }
function strict_write($a,$v){ $a->fs=$v; $a->o->af=$v; return gettype($a->fs).gettype($a->o->af); }
function strict_stale(){ $x=new SLib; try{ $x->fs++; }catch(\TypeError $e){ return "left"; } return "none"; }
function strict_closure(){ return function($a,$v){ $a->fs=$v; $a->o->af=$v; $a->s=$v; }; }
function strict_closure2(){ return function($a,$v){ $a->fs=$v; $a->o->fs=$v; return gettype($a->fs); }; }
