<?php
class Foo {} class_alias("Foo", "Bar\\BazQux"); var_dump(in_array("bar\\bazqux", get_declared_classes()), in_array("Bar\\BazQux", get_declared_classes()), class_exists("Bar\\BazQux"), get_class(new Bar\BazQux));
