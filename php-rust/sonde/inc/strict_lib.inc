<?php declare(strict_types=1);
function sf(float|string $x){return $x;} function sf2(float|bool $x){return $x;}
function call_weak_from_strict($v){return w($v);} function call_weak_from_strict_bad(){return w(true);}
class S{ static function m(float|self $x){return $x;} }
function strict_sets_weak_prop($o){$o->p=5;return $o->p;} function strict_sets_weak_prop_bad($o){$o->p=true;return $o->p;}
function sret():float|string{return 5;} function sret_bad():float|string{return true;}
function strict_map(){return array_map('w',[1,true]);} function strict_w2(){return w2(1);} function strict_w2_bad(){return w2("1");}
function strict_m($o){return $o->m(5);}
