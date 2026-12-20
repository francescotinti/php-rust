<?php
interface I { const X = 1; } interface J { const X = 2; } interface M extends I, J {} echo "x";
