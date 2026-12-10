<?php
try { assert(0 && function() { class B extends \A\C implements D { use T; public function __construct(public readonly int $a = 1, protected ?string $b = null) {} abstract protected function q(int|string $a, ...$rest): static; } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
