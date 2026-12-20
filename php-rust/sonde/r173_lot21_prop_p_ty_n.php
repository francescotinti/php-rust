<?php
interface I {} interface J {} class A { public I&J $v; } class B extends A { public J&I $v; } class C extends A { public I $v; } echo "x";
