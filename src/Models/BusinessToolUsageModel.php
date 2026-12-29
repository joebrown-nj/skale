<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Entities\BusinessToolUsageEntity;
use Doctrine\ORM\EntityManager;
use Throwable;

final class BusinessToolUsageModel
{
    public function __construct(private readonly EntityManager $entityManager) {}

    public function record(
        string $tool,
        string $event,
        string $status,
        ?string $targetHost = null,
        ?int $pageCount = null,
        ?string $ipAddress = null,
        ?string $sessionHash = null,
    ): bool {
        try {
            $usage = new BusinessToolUsageEntity();
            $usage
                ->setTool($tool)
                ->setEvent($event)
                ->setStatus($status)
                ->setTargetHost($targetHost)
                ->setPageCount($pageCount)
                ->setIpAddress($ipAddress)
                ->setSessionHash($sessionHash);

            $this->entityManager->persist($usage);
            $this->entityManager->flush();
            return true;
        } catch (Throwable $exception) {
            error_log('[business-tool-usage] ' . $exception->getMessage());
            return false;
        }
    }
}
