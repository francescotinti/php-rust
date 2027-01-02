<?php
function foo() {
    yield;
}

$gens = [
    (new class() {
        function a() {
            yield from foo();
        }
    })->a(),
    (function() {
        yield;
    })(),
    foo(),
];

foreach ($gens as $gen) {
    $ref = new ReflectionGenerator($gen);

    echo "Before: ", $ref->getFunction()->getName(), PHP_EOL;

    foreach ($gen as $dummy) {
        echo "Inside: ", $ref->getFunction()->getName(), PHP_EOL;
    }

    echo "After: ", $ref->getFunction()->getName(), PHP_EOL;
}
