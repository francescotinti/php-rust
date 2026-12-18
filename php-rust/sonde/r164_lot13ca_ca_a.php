<?php
#[\MyAttribute] const MY_CONST = "one"; #[\MyOtherAttribute] const MY_CONST = "two"; echo MY_CONST, "\n", (new ReflectionConstant("MY_CONST"))->getAttributes()[0]->getName(), "\n"; #[\Solo] const OTHER = 1; echo (new ReflectionConstant("OTHER"))->getAttributes()[0]->getName(), "\n";
