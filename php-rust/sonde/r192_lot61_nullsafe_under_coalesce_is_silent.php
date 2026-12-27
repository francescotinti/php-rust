<?php
class O { public $p = 5; public $n = null; function m() { return $this; } } $o = new O; var_dump($und?->foo ?? 'd', $u2?->a->b ?? 'd', $u3?->a['x'] ?? 'd', $o?->p ?? 'd', $o?->n ?? 'd', $o?->nope ?? 'd', $u4?->foo() ?? 1, $u5?->foo()->bar ?? 2, isset($u6?->foo()->x), $o?->m()?->p ?? 3); var_dump($u7?->foo); var_dump($u8?->a?->foo() ?? 5); var_dump(empty($u9?->foo()));
