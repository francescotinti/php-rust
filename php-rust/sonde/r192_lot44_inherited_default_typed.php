<?php
class Foo { const N = 5; public int $n = self::N * 2; public array $l = [self::N]; } class Bar extends Foo { const N = 7; public string $own = self::N . "x"; } var_dump(new Bar);
