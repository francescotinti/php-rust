<?php
function p3($a, $b, $c=3){ return 1; }
function pt(int $a, string $b, $c=3){ try { return 1; } catch(Exception $e){} }
function gen3($a, $b, $c=3){ yield $a; }
function gent(int $a, $b){ try { yield $a; } finally { echo '[gf]'; } }
class K { function __construct(public $a, public $b, public $c=3){} function gm($a,$b){ yield $a; } static function gs($a,$b){ yield $a; } }
echo "#1 start\n";
function go(){
  (new K(1,2))->gm(b: 1);
}
go();
