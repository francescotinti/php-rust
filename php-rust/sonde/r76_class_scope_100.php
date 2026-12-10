<?php
class B0 { const Y = 3; static function g() { return 4; } function __construct(public int $v = 1) {} } class B extends B0 { function __construct() { parent::__construct(2); } function f(): static { return $this; } function h(self $a, parent $b): self|parent|null { return null; } const Z = parent::Y + self::Y; public ?parent $p = null; } echo B::Z, get_class((new B)->f());
echo "Done\n";
