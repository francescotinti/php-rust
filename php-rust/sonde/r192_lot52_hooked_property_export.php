<?php
abstract class C {
    public string $a { get => 'x'; set => $value; }
    public $b { get => 1; }
    public int $c = 3 { set { $this->c = $value; } }
    public $d { &get => $this->d; }
    abstract public $e { get; set; }
    public $f { final get => 1; }
    protected private(set) int $g { get => 1; set(int $v) {} }
    public $plain = 5;
    public static $s;
    public readonly int $ro;
    final public $fin { get => 2; }
}
interface I { public $ip { get; } }
class D extends C { public $e { get => 1; set {} } }
foreach (['C', 'I', 'D'] as $n) foreach ((new ReflectionClass($n))->getProperties() as $p) echo $p;
echo strtok((string)new ReflectionClass('C'), "\n"), "\n", strtok((string)new ReflectionClass('I'), "\n"), "\n", strtok((string)new ReflectionObject(new D), "\n"), "\n";
