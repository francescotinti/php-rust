<?php
interface K { const X = 1; } interface I extends K {} interface J extends K {} class B implements I, J {} class A implements I {} class C extends A implements J {} echo "x";
