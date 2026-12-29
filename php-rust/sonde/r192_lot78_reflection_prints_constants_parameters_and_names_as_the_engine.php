<?php
class K { const T = true; const F = false; const N = null; const A = [1]; const S = 's'; const FL = 1.0; public function Foo() {} private function priv() {} private $pp; protected $pr; private static $ps; }
class L extends K {} interface I1 {} abstract class Ab1 implements IteratorAggregate {} class It implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([]); } } trait Tr {}
echo new ReflectionClassConstant('K', 'T'), new ReflectionClassConstant('K', 'F'), new ReflectionClassConstant('K', 'N'), new ReflectionClassConstant('K', 'A'), new ReflectionClassConstant('K', 'FL');
echo (new ReflectionMethod('K', 'foo'))->name, (new ReflectionMethod('L', 'FOO'))->getName(), (new ReflectionClass('L'))->getMethod('fOO')->name, "\n";
foreach (['I1', 'Ab1', 'It', 'Tr', 'ArrayObject', 'Traversable', 'Iterator', 'Generator', 'stdClass', 'ArrayIterator'] as $c) { echo $c, ' '; var_dump((new ReflectionClass($c))->isIterable()); }
function pf($a = [1, 'k' => 'v'], $b = 'it\'s', $c = [[], [1]], $d = 1.0, $e = null, $g = 'a long string beyond fifteen') {} echo new ReflectionFunction('pf');
$ary = [1]; try { ReflectionReference::fromArrayElement($ary, 3); } catch (Throwable $e) { echo get_class($e), $e->getMessage(), "\n"; } try { ReflectionReference::fromArrayElement($ary, 'x'); } catch (Throwable $e) { echo get_class($e), $e->getMessage(), "\n"; }
