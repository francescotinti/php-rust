<?php
echo (new ReflectionMethod("ArrayObject", "__construct"))->getParameters()[1], "\n", (new ReflectionMethod("DateTime", "setTime"))->getParameters()[0], "\n";
