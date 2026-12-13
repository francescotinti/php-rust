<?php
class C { public static ?string $s = null; } C::$s = 12; var_dump(C::$s); C::$s = null; var_dump(C::$s);
