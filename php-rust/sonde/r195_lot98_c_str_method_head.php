<?php
foreach ([["Countable", "count"], ["ArrayObject", "__construct"], ["DateTimeZone", "listIdentifiers"], ["FilesystemIterator", "current"], ["Exception", "__toString"]] as [$c, $m]) echo strtok((string)new ReflectionMethod($c, $m), "\n"), "\n";
