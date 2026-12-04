<?php

declare(strict_types=1);

namespace LaravelExamples\QueryChunking;

use Illuminate\Database\ConnectionInterface;

final class BackfillMarker
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function mark(int $maxId): int
    {
        $updated = 0;
        $this->db->table('items')->where('id', '<=', $maxId)->where('processed', 0)
            ->select('id')->chunkById(100, function ($rows) use (&$updated) {
                $updated += $this->db->table('items')->whereIn('id', $rows->pluck('id'))
                    ->where('processed', 0)->update(['processed' => 1]);
            });

        return $updated;
    }
}
