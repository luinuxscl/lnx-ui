<?php

use Luinuxscl\LnxUi\Tone;

it('declara en una vista escaneada por Tailwind cada clase de Tone', function () {
    $scanned = file_get_contents(__DIR__.'/../../resources/views/support/tone-color-classes.blade.php');
    $declared = preg_split('/\s+/', $scanned);

    $colors = [...array_keys((new ReflectionClassConstant(Tone::class, 'CLASSES'))->getValue()), 'accent'];

    foreach ($colors as $color) {
        foreach (explode(' ', Tone::classes($color)) as $class) {
            expect($declared)->toContain($class);
        }
    }
});
