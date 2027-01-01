<?php
enum E: int implements JsonSerializable {
    case A = 1;
    function jsonSerialize(): mixed { return 1; }
}
echo json_encode(E::A), "\n";
