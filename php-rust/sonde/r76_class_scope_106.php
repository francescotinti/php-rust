<?php
interface Ifc { const X = 1; const Y = self::X; function f(self $a): static; } echo Ifc::Y;
echo "Done\n";
