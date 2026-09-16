<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Exception\ImmutableException;
    use STDW\Immutable\Exception\ImmutableAccessException;


    it('41 rejects invalid property names', function () {
        expect(fn() => new Immutable(['invalid-key' => 'x']))
            ->toThrow(ImmutableException::class, "Invalid property name 'invalid-key'");
    });

    it('42 rejects mixed arrays', function () {
        expect(fn() => new Immutable(['name' => 'Sidney', 10 => 'x']))
            ->toThrow(ImmutableException::class, 'Mixed arrays are not supported');
    });

    it('43 rejects mutation attempts (object)', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(fn() => call_user_func(function () use ($obj) {
            $obj->name = 123;
        }))->toThrow(ImmutableAccessException::class, 'Cannot modify immutable object');

        expect( function() use ($obj) {
            unset($obj->name);
        })->toThrow(ImmutableAccessException::class, 'Cannot unset properties on immutable objects');
    });

    it('44 rejects mutation attempts (list)', function () {
        $obj = new Immutable(['Sidney']);

        expect(fn() => call_user_func(function () use ($obj) {
            $obj[0] = 123;
        }))->toThrow(ImmutableAccessException::class, 'Cannot modify immutable object');

        expect( function() use ($obj) {
            unset($obj[0]);
        })->toThrow(ImmutableAccessException::class, 'Cannot modify immutable object');
    });
