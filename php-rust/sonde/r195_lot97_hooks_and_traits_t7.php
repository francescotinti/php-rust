<?php
trait A{function a(){return function(){return 4;};}} trait B{use A;} trait C{use A;} class D{use B,C;} echo (new D)->a()();
