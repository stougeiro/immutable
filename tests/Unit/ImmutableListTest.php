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
            ->toThrow(ImmutableAccessException::class, 'Property access is only allowed on objects');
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

    it('24 offsetGet returns null for out-of-bounds index', function () {
        $list = new Immutable([10, 20, 30]);

        expect($list[999])->toBeNull();
    });

    it('25 offsetExists returns false for non-existent index', function () {
        $list = new Immutable([10, 20, 30]);

        expect(isset($list[999]))->toBeFalse();
        expect(isset($list[0]))->toBeTrue();
    });
