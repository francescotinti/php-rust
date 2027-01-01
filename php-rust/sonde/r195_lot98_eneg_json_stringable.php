<?php
class A implements JsonSerializable, Stringable {
    function jsonSerialize(): array { return []; }
    function __toString(): string { return ""; }
}
echo json_encode(new A), "\n";
