<?php
class Orig {} class_alias("Orig", "Alias_One"); class Later {} interface I {} class_alias("I", "I_Alias"); interface J {} echo implode(",", array_slice(get_declared_classes(), -3)), "\n", implode(",", array_slice(get_declared_interfaces(), -3)), "\n";
