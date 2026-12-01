<?php declare(strict_types=1);

use STDW\Structure\Immutable\Immutable;
use STDW\Structure\Immutable\Exception\ImmutableAccessException;
use STDW\Structure\Immutable\Exception\ImmutableException;
use Tests\Fixtures\Status;


class SubImmutable extends Immutable
{ }


it('rejects nested plain objects with the path', function () {
    $error = null;

    try {
        Immutable::fromArray(['user' => ['obj' => new stdClass()]]);
    } catch (ImmutableException $exception) {
        $error = $exception;
    }

    expect($error)->not->toBeNull()
        ->and($error->getMessage())->toContain('root.user.obj')
        ->and($error->getMessage())->toContain('stdClass');
});

it('rejects resources', function () {
    $resource = fopen('php://memory', 'r');

    try {
        expect(fn () => Immutable::fromArray(['handle' => $resource]))
            ->toThrow(ImmutableException::class);
    } finally {
        if (is_resource($resource)) {
            fclose($resource);
        }
    }
});

it('accepts enums as immutable values', function () {
    $obj = Immutable::fromArray(['status' => Status::Active]);

    expect($obj->status)->toBe(Status::Active)
        ->and($obj->toArray()['status'])->toBe(Status::Active);
});

it('rejects non-sequential integer keys', function () {
    expect(fn () => Immutable::fromArray([3 => 'a', 4 => 'b']))
        ->toThrow(ImmutableException::class, 'Non-sequential integer keys are not supported');
});

it('preserves list keys and order', function () {
    $list = Immutable::fromArray([10, 20, 30]);

    expect($list->toArray())->toBe([10, 20, 30])
        ->and(array_is_list($list->toArray()))->toBeTrue();
});

it('guards against excessive nesting', function () {
    $data = ['leaf' => 'value'];

    for ($i = 0; $i < 300; $i++) {
        $data = ['node' => $data];
    }

    expect(fn () => Immutable::fromArray($data))
        ->toThrow(ImmutableException::class, 'Maximum nesting depth');
});

it('has distinguishes null from absent while isset does not', function () {
    $obj = Immutable::fromArray(['name' => null]);

    expect($obj->has('name'))->toBeTrue()
        ->and($obj->has('missing'))->toBeFalse()
        ->and(isset($obj->name))->toBeFalse();
});

it('returns the subclass from fromArray', function () {
    $obj = SubImmutable::fromArray(['name' => 'Sidney']);

    expect($obj)->toBeInstanceOf(SubImmutable::class);
});

it('exposes exceptions as RuntimeException', function () {
    expect(is_subclass_of(ImmutableException::class, RuntimeException::class))->toBeTrue();
});

it('allows cloning immutable instances', function () {
    $original = Immutable::fromArray(['name' => 'Sidney']);
    $clone = clone $original;

    expect($clone)->not->toBe($original)
        ->and($clone->toArray())->toBe($original->toArray());
});

it('is safe to load the helper file more than once', function () {
    require __DIR__ .'/../../src/functions.php';

    expect(immutable(['name' => 'Sidney']))->toBeInstanceOf(Immutable::class);
});

it('does not leak references from the source array', function () {
    $source = ['value' => 1];
    $reference = &$source['value'];

    $immutable = Immutable::fromArray($source);

    $reference = 99;

    expect($immutable->toArray()['value'])->toBe(1);
});

it('returns an independent array copy', function () {
    $immutable = Immutable::fromArray(['nested' => ['value' => 1]]);

    $array = $immutable->toArray();
    $array['nested']['value'] = 99;

    expect($immutable->toArray()['nested']['value'])->toBe(1);
});

it('blocks serialization', function () {
    $immutable = Immutable::fromArray(['name' => 'Sidney']);

    expect(fn () => serialize($immutable))
        ->toThrow(ImmutableAccessException::class);
});

it('blocks unserialization of crafted payloads', function () {
    $payload = 'O:'. strlen(Immutable::class) .':"'. Immutable::class .'":0:{}';

    expect(fn () => unserialize($payload))
        ->toThrow(ImmutableAccessException::class);
});
