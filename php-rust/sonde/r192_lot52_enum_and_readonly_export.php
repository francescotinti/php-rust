<?php
enum E { case A; const K = 1; function m() {} }
enum B: string implements Countable { case A = 'a'; function count(): int { return 1; } }
readonly class R {}
final readonly class FR {}
abstract readonly class AR {}
class H { public string $a { set { } } public string $b { set(string|int $v) { } } public $c { set { } } public ?int $d { set => $value; get => 1; } }
foreach (['E', 'B'] as $n) echo new ReflectionClass($n);
foreach (['R', 'FR', 'AR'] as $n) echo strtok((string)new ReflectionClass($n), "\n"), "\n";
echo strtok((string)new ReflectionObject(E::A), "\n"), "\n";
foreach (['a', 'b', 'c', 'd'] as $p) { $h = (new ReflectionProperty('H', $p))->getHook(PropertyHookType::Set); echo $h; $q = $h->getParameters()[0]; var_dump($q->name, (string)$q->getType(), $q->hasType()); }
echo (new ReflectionProperty('H', 'd'))->getHook(PropertyHookType::Get);
