<?php declare(strict_types=1);
class S { public float|string $fs="5"; public string $s="s"; public bool $thr=false; public int $n=0;
  function __toString(): string { $this->n++; try{ $this->fs++; }catch(\TypeError $e){} if($this->thr) throw new \RuntimeException("boom"); return "str"; } }
class S2 { public float|string $fs="5"; public string $s="s";
  function __toString(): string { $this->s=&$this->fs; try{ $this->fs+=1; }catch(\TypeError $e){} throw new \LogicException("boom2"); } }
function sbump($o){ try{$o->fs++;}catch(\TypeError $e){ return "TE"; } return "ok"; }
function sdyn($o){ try{$n="fs";$o->$n=5;}catch(\TypeError $e){ return "TE"; } return "ok"; }
function splain($o,$p,$v){ $o->$p=$v; }
function sset($o,$v){ $o->fs=$v; return $o->fs; }
function sweakset($o,$v){ $o->s=$v; }
