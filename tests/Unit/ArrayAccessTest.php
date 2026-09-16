<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Exception\ImmutableAccessException;


    it('81 offsetExists throws on assoc objects', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(fn() => isset($obj[0]))
            ->toThrow(ImmutableAccessException::class, 'Index access is only allowed on lists');
    });

    it('82 offsetGet throws on assoc objects', function () {
        $obj = new Immutable(['name' => 'Sidney']);

        expect(fn() => $obj[0])
            ->toThrow(ImmutableAccessException::class, 'Index access is only allowed on lists');
    });

    it('83 offsetSet throws on list', function () {
        $list = new Immutable([10, 20, 30]);

        expect(fn() => $list[0] = 999)
            ->toThrow(ImmutableAccessException::class, 'Cannot modify immutable object');
    });

    it('84 offsetUnset throws on list', function () {
        $list = new Immutable([10, 20, 30]);

        expect(function () use ($list) {
            unset($list[0]);
        })->toThrow(ImmutableAccessException::class, 'Cannot modify immutable object');
    });
