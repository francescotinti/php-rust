<?php
class P { function f(): static|false { return false; } function g(): self|false { return $this; } function h(parent|false $x = false) {} } $p = new P; var_dump($p->f(), $p->g());
