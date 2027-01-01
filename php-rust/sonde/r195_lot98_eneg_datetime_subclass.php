<?php
class A extends DateTime {
    function format(string $f): string { return "x"; }
    function setTimezone(DateTimeZone $tz): static { return $this; }
}
echo (new A)->format("Y"), "\n";
