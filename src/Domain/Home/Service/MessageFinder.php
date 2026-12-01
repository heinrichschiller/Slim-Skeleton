<?php

declare(strict_types=1);

namespace App\Domain\Home\Service;

use App\Domain\Home\Data\Message;
use App\Domain\Home\Exception\MessageNotFoundException;
use App\Domain\Home\Repository\MessageFinderRepository;

final class MessageFinder
{
    public function __construct(
        private MessageFinderRepository $repository
    ) {
    }

    public function findById(int $id): Message
    {
        $data = $this->repository->findById($id);

        if ($data === null) {
            throw new MessageNotFoundException($id);
        }

        return $this->transformDataToMessage($data);
    }

    private function transformDataToMessage(string $data): Message
    {
        return new Message(
            message: $data
        );
    }
}
