<?php

declare(strict_types=1);

namespace App\Action\Home;

use App\Domain\Home\Exception\MessageNotFoundException;
use App\Domain\Home\Service\MessageFinder;
use App\Factory\LoggerFactory;
use Fig\Http\Message\StatusCodeInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Log\LoggerInterface;

final class HomeAction
{
    private LoggerInterface $logger;

    public function __construct(
        private MessageFinder $messageFinder,
        LoggerFactory $loggerFactory
    ) {
        $this->logger = $loggerFactory
            ->addFileHandler('home-action.log')
            ->createLogger();
    }

    /**
     * @param array<string> $args
     */
    public function __invoke(Request $request, Response $response, array $args = []): Response
    {
        $id = (int) ($args['id'] ?? 0);

        try {
            $message = $this->messageFinder->findById($id);

            $this->logger->info(sprintf('message output: %s', $message->getMessage()));

            $response->getBody()->write($message->getMessage());

            return $response
                ->withStatus(StatusCodeInterface::STATUS_OK)
                ->withHeader('Content-Type', 'text/plain');
        } catch (MessageNotFoundException $e) {
            $this->logger->warning($e->getMessage());

            $response->getBody()->write('Message not found');

            return $response
                ->withStatus(StatusCodeInterface::STATUS_OK)
                ->withHeader('Content-Type', 'text/plain');
        }
    }
}
