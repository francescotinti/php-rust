<?php
$o = new stdClass; class S { function __toString() { return "a"; } } $s = new S; $c = function() {};
foreach ([["o", $o, ""], ["o", $o, "x"], ["o", $o, null], ["o", $o, 1], ["o", $o, 1.5], ["o", $o, true], ["o", $o, false], ["o", $o, []], ["s", $s, "a"], ["s", $s, "b"], ["s", $s, ""], ["c", $c, ""], ["c", $c, "Closure"]] as [$n, $a, $b]) {
  echo $n, ' ', json_encode($b), ': ', json_encode([@($a == $b), @($a != $b), @($a < $b), @($b < $a), @($a > $b), @($b > $a), @($a <= $b), @($a >= $b), @($a <=> $b), @($b <=> $a)]), "\n"; }
enum En { case A; } enum Eb: string { case A = 'a'; }
class D { public $x = 1; } $d = new D; $g = (function() { yield 1; })(); $ao = new ArrayObject([1]); $dt = new DateTime('2020-01-01');
foreach ([["en", En::A, "A"], ["eb", Eb::A, "a"], ["d", $d, "D"], ["d", $d, "1"], ["g", $g, "x"], ["ao", $ao, ""], ["dt", $dt, "2020"], ["o", $o, "0"], ["s", $s, "A"]] as [$n, $a, $b]) {
  echo $n, ' ', json_encode($b), ': ', json_encode([@($a == $b), @($a < $b), @($b < $a), @($a > $b), @($b > $a), @($a <=> $b), @($b <=> $a)]), "\n"; }
$arr = ["b", $o, "a", $d, ""]; sort($arr); echo json_encode(array_map(fn($v) => is_object($v) ? get_class($v) : $v, $arr)), "\n";
$arr = [$o, "b", "a"]; rsort($arr); echo json_encode(array_map(fn($v) => is_object($v) ? get_class($v) : $v, $arr)), "\n";
var_dump(max("z", $o) === $o, min("z", $o), max($o, "z") === $o, in_array("x", [$o]), array_search($o, ["x"]));
$u = ["x", $o, "x"]; usort($u, fn($a, $b) => $a <=> $b); echo json_encode(array_map(fn($v) => is_object($v) ? 'O' : $v, $u)), "\n";
var_dump(match(true) { $o > "a" => 1, default => 2 }, "abc" == $o, $o == "abc", null < $o, $o < null, $o < true, $o < false, [] < $o, 1.5 < $s);
