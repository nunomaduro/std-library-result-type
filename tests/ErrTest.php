<?php

use StdLibrary\ResultType\Err;

it('is not ok', function (): void {
    $result = new Err('error');

    expect($result->isOk())->toBeFalse();
});
