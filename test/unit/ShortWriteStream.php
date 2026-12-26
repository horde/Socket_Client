<?php

declare(strict_types=1);

/**
 * Copyright 2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 */

namespace Horde\Socket\Client\Test\Unit;

/**
 * Stream wrapper that accepts only the first bytes, like a connection that
 * the server closes.
 */
class ShortWriteStream
{
    /** @var resource|null */
    public $context;

    private int $left;

    /**
     * @param int $length  Number of bytes to accept.
     *
     * @return resource
     */
    public static function open(int $length)
    {
        if (!in_array('horde-short-write', stream_get_wrappers(), true)) {
            stream_wrapper_register('horde-short-write', self::class);
        }

        return fopen('horde-short-write://' . $length, 'r+');
    }

    public function stream_open(string $path): bool
    {
        $this->left = (int) substr($path, strlen('horde-short-write://'));

        return true;
    }

    public function stream_write(string $data): int
    {
        $written = min($this->left, strlen($data));
        $this->left -= $written;

        return $written;
    }

    public function stream_eof(): bool
    {
        return true;
    }
}
