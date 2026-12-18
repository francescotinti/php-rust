<?php
#[Attribute] class FA {} $a = #[FA] fn() => true; var_dump(count((new ReflectionFunction($a))->getAttributes())); $b = #[FA] static fn($x) => $x; var_dump((new ReflectionFunction($b))->getAttributes()[0]->getName(), $b(3)); $c = fn() => 1; var_dump(count((new ReflectionFunction($c))->getAttributes()));
