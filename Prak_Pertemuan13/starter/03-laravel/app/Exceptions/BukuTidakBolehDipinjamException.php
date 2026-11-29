<?php

namespace App\Exceptions;

class BukuTidakBolehDipinjamException extends PerpustakaanException
{
    public function __construct(string $isbn, string $alasan)
    {
        parent::__construct(
            "Buku {$isbn} tidak boleh dipinjam: {$alasan}.",
            422,
            ['isbn' => $isbn, 'alasan' => $alasan],
        );
    }
}
