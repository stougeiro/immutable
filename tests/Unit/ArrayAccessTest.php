<?php declare(strict_types=1);

use STDW\Structure\Immutable\Immutable;
use STDW\Structure\Immutable\Exception\ImmutableAccessException;


it('81 offsetExists throws on assoc objects', function () {
    $obj = Immutable::fromArray(['name' => 'Sidney']);

    expect(fn() => isset($obj[0]))
        ->toThrow(ImmutableAccessException::class, 'Index access is only allowed on lists');
});
