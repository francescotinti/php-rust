<?php
trait T2 { function f() { return [parent::class, self::class, static::class]; } function g(self $s): static { return $this; } } class TB {} class TC extends TB { use T2; } echo implode(",", (new TC)->f());
echo "Done\n";
