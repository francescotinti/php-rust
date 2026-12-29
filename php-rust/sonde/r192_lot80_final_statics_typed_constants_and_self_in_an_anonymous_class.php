<?php
class A { public $p = 1; public static $s = 5; public static final $sf = 1; public final $f = 1; function r(): self { return $this; } function st(): static { return $this; } }
foreach (['p', 's', 'sf', 'f'] as $n) { $r = new ReflectionProperty('A', $n); echo $n, ' ', $r->getModifiers(), ' ', json_encode($r->isFinal()), "\n"; }
$o = new class { function r(): self {} function p(self $x, ?self $y) {} };
echo (new ReflectionMethod('A', 'r'))->getReturnType()->getName(), ' ', (new ReflectionMethod('A', 'st'))->getReturnType()->getName(), "\n";
echo (new ReflectionMethod($o, 'r'))->getReturnType()->getName(), ' ', (new ReflectionMethod($o, 'p'))->getParameters()[0]->getType(), ' ', (new ReflectionMethod($o, 'p'))->getParameters()[1]->getType(), "\n";
interface I {}
class K { const ?int A = 1; const int|string B = 'x'; const C = 2; final public const array D = []; const I|null F = null; const mixed G = 1; const bool J = true; const ?K M = null; }
foreach ((new ReflectionClass('K'))->getReflectionConstants() as $c) { echo $c->name, ' ', json_encode($c->hasType()), ' ', $c->getType() === null ? 'null' : get_class($c->getType()) . ' ' . $c->getType() . ' ' . json_encode($c->getType()->allowsNull()), ' | ', $c; }
