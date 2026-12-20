<?php
interface I {} interface J {} class A { public (I&J)|null $v; } class B extends A { public null|(J&I) $v; } class C extends A { public I|null $v; } echo "x";
