<?php

declare(strict_types=1);

namespace LaravelExamples\QueryChunking\Tests;

use LaravelExamples\QueryChunking\BackfillMarker;
use Illuminate\Database\ConnectionInterface;
use PHPUnit\Framework\TestCase;

final class BackfillMarkerTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE items (id INTEGER PRIMARY KEY, processed INTEGER NOT NULL DEFAULT 0)");
    }

    public function test_processes_more_than_one_chunk_up_to_the_watermark(): void
    {
        $this->db->table('items')->insert(array_map(static fn (int $id) => ['id' => $id], range(1, 205)));
        $marker = new BackfillMarker($this->db);
        self::assertSame(204, $marker->mark(204));
        self::assertSame(0, $marker->mark(204));
        self::assertSame([205], $this->db->table('items')->where('processed', 0)->pluck('id')->all());
    }
}
