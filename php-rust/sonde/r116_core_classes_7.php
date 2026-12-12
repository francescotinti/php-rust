<?php
var_dump(class_exists("Deprecated"), (new ReflectionClass("Attribute"))->isFinal(), (new ReflectionClass("SensitiveParameterValue"))->isFinal(), (new ReflectionClass("NoDiscard"))->isFinal());
