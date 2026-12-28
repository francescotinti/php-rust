<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

enum Foo { case Bar; const Baz = self::Bar; const N = 1; } enum Bk: int { case One = 1; } class NotEnum {}
t(fn() => new ReflectionEnum('NotEnum'));
t(fn() => (new ReflectionEnum('Foo'))->getName());
t(fn() => new ReflectionEnumUnitCase('Foo', 'Baz'));
t(fn() => new ReflectionEnumUnitCase('Foo', 'N'));
t(fn() => (new ReflectionEnumUnitCase('Foo', 'Bar'))->getName());
t(fn() => new ReflectionEnumBackedCase('Foo', 'Bar'));
t(fn() => (new ReflectionEnumBackedCase('Bk', 'One'))->getBackingValue());
t(fn() => new ReflectionEnumBackedCase([], 'One'));
#[A1, A2(a: "foo", b: 1234), A3("foo", 1234, [1, 2], null, true, 1.5, ['k' => [1, 'z' => false], 3 => 'x'], [])]
function attributed() {}
foreach ((new ReflectionFunction('attributed'))->getAttributes() as $a) { echo $a; }
