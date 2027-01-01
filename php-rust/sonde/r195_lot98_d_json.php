<?php
class A implements JsonSerializable {
    function jsonSerialize() { return 1; }
}
echo json_encode(new A), "\n";
