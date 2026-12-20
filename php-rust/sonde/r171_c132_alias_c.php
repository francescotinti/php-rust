<?php
class_alias("ArrayObject", "AO"); class X {} class_alias("X", "Y"); if (true) { class Z {} } echo implode(",", array_slice(get_declared_classes(), -4)), "\n";
