<?php
final class Fc {} readonly class Rc {} class Pf { final public $a = 1; public private(set) int $c = 3; public $d; function __construct(final public readonly int $e = 5) {} }
foreach (['a', 'c', 'd', 'e'] as $n) { $r = new ReflectionProperty('Pf', $n); echo $n, ' ', var_export($r->isFinal(), true), ' ', $r->getModifiers(), ' ', implode(',', Reflection::getModifierNames($r->getModifiers())), ' | ', trim((string) $r), "\n"; }
foreach (['Fc', 'Rc', 'Pf'] as $c) { $r = new ReflectionClass($c); echo $c, ' ', var_export($r->isReadOnly(), true), ' ', $r->getModifiers(), ' ', implode(',', Reflection::getModifierNames($r->getModifiers())), "\n"; }
echo ReflectionClass::IS_READONLY, ' ', ReflectionClass::IS_FINAL, ' ', ReflectionProperty::IS_FINAL, "\n";
