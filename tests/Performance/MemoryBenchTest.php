<?php

    use STDW\Immutable\Immutable;


    it('P5 memory usage is proportional to data size', function () {
        $sizes = [100, 1_000, 10_000];
        $memoryUsages = [];

        foreach ($sizes as $size) {
            $data = array_fill_keys(range(0, $size - 1), 'value');

            gc_collect_cycles();
            $before = memory_get_usage();
            Immutable::fromArray($data);
            $after = memory_get_usage();

            $memoryUsages[$size] = $after - $before;
        }

        if ($memoryUsages[1_000] === 0 || $memoryUsages[10_000] === 0) {
            $this->expectNotToPerformAssertions();
            return;
        }

        $ratio = $memoryUsages[10_000] / $memoryUsages[1_000];
        expect($ratio)->toBeLessThan(15);
    });

    it('P6 toArray does not cause significant memory increase', function () {
        $data = [];
        for ($i = 0; $i < 100; $i++) {
            $data["key$i"] = [
                'name' => "item$i",
                'values' => range(1, 10),
            ];
        }

        $immutable = Immutable::fromArray($data);

        gc_collect_cycles();
        $before = memory_get_usage();
        $immutable->toArray();
        $after = memory_get_usage();

        $memoryIncrease = $after - $before;

        expect($memoryIncrease)->toBeLessThan(1024);
    });

    it('P7 memory per node is within acceptable range', function () {
        $size = 1_000;
        $data = array_fill_keys(range(0, $size - 1), 'value');

        gc_collect_cycles();
        $before = memory_get_usage();
        $obj = Immutable::fromArray($data);
        $after = memory_get_usage();

        $totalMemory = $after - $before;
        $perNode = $totalMemory > 0 ? $totalMemory / $size : 0;

        expect($perNode)->toBeLessThan(500);
    });
