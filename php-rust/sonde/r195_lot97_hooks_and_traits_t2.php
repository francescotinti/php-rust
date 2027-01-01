<?php
trait A{function a(){echo 1;}} trait B{use A;} trait C{use A;function b(){}} class D{use B,C,A;} (new D)->a();
