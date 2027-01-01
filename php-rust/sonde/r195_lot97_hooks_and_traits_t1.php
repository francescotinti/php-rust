<?php
trait A{function a(){static $n=0;echo ++$n;}} trait B{use A;} trait C{use A;} class D{use B,C;} (new D)->a();(new D)->a();
