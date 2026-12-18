<?php
class Clazz { #[\Deprecated(self::TEST)] public const TEST = "from itself"; #[\Deprecated(Clazz::T4)] public const T4 = "named"; #[\Deprecated] public const T2 = "x"; #[\Deprecated(self::T2)] public const T3 = "y"; } echo Clazz::TEST, "\n"; echo Clazz::T4, "\n"; echo Clazz::T3, "\n"; echo Clazz::TEST, "\n"; echo constant("Clazz::TEST"), "\n";
