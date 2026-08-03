<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Exception\ImmutableAccessException;


    it('21 allows index access on lists', function () {
        $list = new Immutable([10, 20, 30]);

        expect($list[0])->toBe(10);
        expect($list[1])->toBe(20);
    });

    it('22 throws on property access for lists', function () {
        $list = new Immutable([10, 20, 30]);

        expect(fn() => $list->foo)
            ->toThrow(ImmutableAccessException::class);
    });

    it('23 allows iteration on lists', function () {
        $array = [10, 20, 30];
        $list = new Immutable($array);
        $collected = [];

        foreach ($list as $v) {
            $collected[] = $v;
        }

        expect($collected)->toEqual($array);
    });
