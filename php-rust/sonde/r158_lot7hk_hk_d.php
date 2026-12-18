<?php
echo 1; class C { public int $p { get => 1; } public string $t { #[\Other] get => "a"; set { $this->t = $value; } } } $c = new C; echo $c->p, $c->t;
