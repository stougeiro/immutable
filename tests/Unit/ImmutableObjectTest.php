<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Exception\ImmutableAccessException;


    beforeEach(function () {
        $this->obj = new Immutable(['name' => 'Sidney']);
    });


    it('31 allows property access on objects', function () {
        expect($this->obj->name)->toBe('Sidney');
    });

    it('32 throws on index access for objects', function () {
        expect(fn() => $this->obj[0])
            ->toThrow(ImmutableAccessException::class, 'Index access is only allowed on lists');
    });

    it('33 does not allow iteration on objects', function () {
        expect(fn() => iterator_to_array($this->obj))
            ->toThrow(ImmutableAccessException::class, 'Iteration is only allowed on lists');
    });

    it('34 __get returns null for non-existent keys', function () {
        expect($this->obj->nonExistent)->toBeNull();
    });

    it('35 __isset returns false for non-existent keys', function () {
        expect(isset($this->obj->nonExistent))->toBeFalse();
    });
