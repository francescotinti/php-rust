<?php
interface I { const X = 1; } interface J { const X = 2; } class B implements I, J { const X = 3; } echo "x";
