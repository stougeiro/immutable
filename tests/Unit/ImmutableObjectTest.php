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
            ->toThrow(ImmutableAccessException::class, 'Index access is only allowed on lists');
    });

    it('33 does not allow iteration on objects', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(fn() => iterator_to_array($obj))
            ->toThrow(ImmutableAccessException::class, 'Iteration is only allowed on lists');
    });

    it('34 __get returns null for non-existent keys', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect($obj->nonExistent)->toBeNull();
    });

    it('35 __isset returns false for non-existent keys', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(isset($obj->nonExistent))->toBeFalse();
    });
