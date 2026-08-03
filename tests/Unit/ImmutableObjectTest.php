<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Exception\ImmutableAccessException;


    it('31 allows property access on objects', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect($obj->name)->toBe('Sidney');
    });

    it('32 throws on index access for objects', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(fn() => $obj[0])
            ->toThrow(ImmutableAccessException::class);
    });

    it('33 does not allow iteration on objects', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(fn() => iterator_to_array($obj))
            ->toThrow(ImmutableAccessException::class);
    });
