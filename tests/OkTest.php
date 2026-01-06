<?php

use StdLibrary\ResultType\Ok;

it('is ok', function (): void {
    $result = new Ok('value');

    expect($result->isOk())->toBeTrue();
});
