<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Contract\ImmutableInterface;
    use STDW\Immutable\Exception\ImmutableException;


    class TestableImmutable extends Immutable
    {
        public function testableIsList(): bool
        { return parent::isList(); }

        public function testableIsAssoc(): bool
        { return parent::isAssoc(); }

        public function testableClassify(array $array): string
        { return parent::classify($array); }
    }


    it('11 classifies lists correctly', function () {
        $array = [10, 20, 30];
        $test = new TestableImmutable($array);

        expect($test->testableIsList())->toBeTrue();
        expect($test->testableIsAssoc())->toBeFalse();
        expect($test->testableClassify($array))->toBe('list');
    });

    it('12 classifies objects correctly', function () {
        $array = [
            'name' => 'Sidney',
            'email' => 'sidney@example.com'
        ];
        $test = new TestableImmutable($array);

        expect($test->testableIsAssoc())->toBeTrue();
        expect($test->testableIsList())->toBeFalse();
        expect($test->testableClassify($array))->toBe('assoc');
    });

    it('13 detects mixed arrays', function () {
        $array = ['x', 'name' => 'Sidney'];

        expect(fn() => new Immutable($array))
            ->toThrow(ImmutableException::class);
    });

    it('14 classifies empty array as list', function () {
        $test = new TestableImmutable([]);

        expect($test->testableIsList())->toBeTrue();
        expect($test->testableIsAssoc())->toBeFalse();
    });

    it('15 fromArray returns ImmutableInterface', function () {
        $obj = Immutable::fromArray(['name' => 'Sidney']);

        expect($obj)->toBeInstanceOf(ImmutableInterface::class);
        expect($obj)->toBeInstanceOf(Immutable::class);
    });

    it('16 immutable helper returns ImmutableInterface', function () {
        $obj = immutable(['name' => 'Sidney']);

        expect($obj)->toBeInstanceOf(ImmutableInterface::class);
        expect($obj)->toBeInstanceOf(Immutable::class);
        expect($obj->name)->toBe('Sidney');
    });

    it('17 immutable helper works with list', function () {
        $list = immutable([10, 20, 30]);

        expect($list)->toBeInstanceOf(ImmutableInterface::class);
        expect($list[0])->toBe(10);
        expect($list[1])->toBe(20);
        expect($list[2])->toBe(30);
    });
