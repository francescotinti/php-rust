<?php
enum B: string implements Countable { case A = 'a'; function count(): int { return 1; } }
enum U implements JsonSerializable { case A; function jsonSerialize(): mixed { return 1; } }
var_dump(class_implements('B'), (new ReflectionClass('U'))->getInterfaceNames(), B::A instanceof BackedEnum, U::A instanceof UnitEnum, count(B::A), B::from('a') === B::A);
