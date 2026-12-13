<?php
class C { const Y = 2; const float X = self::Y; } var_dump(C::X);
