<?php
interface MyS { public function __toString(): string; }
interface Sub extends MyS {}
interface Other {}
abstract class A1 { abstract function __toString(): string; }
class B1 implements Other { function __toString(): string { return ''; } }
class C1 extends B1 {}
class D1 implements Stringable, Other { function __toString(): string { return ''; } }
class E1 implements Other, Stringable { function __toString(): string { return ''; } }
trait T1 { function __toString(): string { return ''; } }
class F1 { use T1; }
enum En: string implements Other { case A = 'a'; }
$an = new class { function __toString(): string { return ''; } };
foreach (['MyS', 'Sub', 'A1', 'B1', 'D1', 'E1', 'F1', 'Stringable', get_class($an)] as $c) {
  $r = new ReflectionClass($c);
  echo strstr($c, "\0", true) ?: $c, ': ', implode(',', $r->getInterfaceNames()), ' | ', implode(',', array_keys(class_implements($c))), ' | ', var_export($r->implementsInterface('Stringable'), true), ' ', var_export(is_subclass_of($c, 'Stringable'), true), ' ', var_export(is_a($c, 'Stringable', true), true), ' ', count($r->getInterfaces()), "\n";
}
var_dump($an instanceof Stringable, new F1 instanceof Stringable, (new ReflectionClass('T1'))->getInterfaceNames());
var_dump(in_array('Stringable', get_declared_interfaces()));

