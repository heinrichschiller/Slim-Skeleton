<?php

declare(strict_types=1);

namespace App\Domain\Home\Exception;

use App\Domain\Exception\DomainRecordNotFoundException;

final class MessageNotFoundException extends DomainRecordNotFoundException
{
    public function __construct(
        private int $messageId,
    ) {
        parent::__construct(
            sprintf(
                'Id %d not found',
                $messageId
            )
        );
    }

    public function getMessageId(): int
    {
        return $this->messageId;
    }
}
