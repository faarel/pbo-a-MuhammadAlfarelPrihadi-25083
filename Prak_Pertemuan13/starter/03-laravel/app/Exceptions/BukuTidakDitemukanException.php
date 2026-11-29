<?php

namespace App\Exceptions;

class BukuTidakDitemukanException extends PerpustakaanException
{
    public function __construct(int|string $id)
    {
        parent::__construct(
            "Buku dengan id {$id} tidak ditemukan.",
            404,
            ['id' => $id],
        );
    }
}
