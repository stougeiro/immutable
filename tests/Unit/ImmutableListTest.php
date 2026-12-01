<?php declare(strict_types=1);

use STDW\Structure\Immutable\Immutable;
use STDW\Structure\Immutable\Exception\ImmutableAccessException;


it('21 allows index access on lists', function () {
    $list = Immutable::fromArray([10, 20, 30]);

    expect($list[0])->toBe(10);
    expect($list[1])->toBe(20);
});

it('22 throws on property access for lists', function () {
    $list = Immutable::fromArray([10, 20, 30]);

    expect(fn() => $list->foo)
        ->toThrow(ImmutableAccessException::class, 'Property access is only allowed on objects');
});

it('23 allows iteration on lists', function () {
    $array = [10, 20, 30];
    $list = Immutable::fromArray($array);
    $collected = [];

    foreach ($list as $v) {
        $collected[] = $v;
    }

    expect($collected)->toEqual($array);
});

it('24 offsetGet returns null for out-of-bounds index', function () {
    $list = Immutable::fromArray([10, 20, 30]);

    expect($list[999])->toBeNull();
});

it('25 offsetExists returns false for non-existent index', function () {
    $list = Immutable::fromArray([10, 20, 30]);

    expect(isset($list[999]))->toBeFalse();
    expect(isset($list[0]))->toBeTrue();
});
