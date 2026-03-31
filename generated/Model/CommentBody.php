<?php

declare(strict_types=1);

/*
 * This file is part of JoliCode's Slack PHP API project.
 *
 * (c) JoliCode <coucou@jolicode.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JoliCode\Nara\Api\Model;

class CommentBody extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var string|null
     */
    protected $comment;
    /**
     * @var int|null
     */
    protected $targetNaId;
    /**
     * @var int|null
     */
    protected $targetObjectId;
    /**
     * @var string|null
     */
    protected $userId;
    /**
     * @var string|null
     */
    protected $parentContributionId;
    /**
     * @var string|null
     */
    protected $status = 'active';

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): self
    {
        $this->initialized['comment'] = true;
        $this->comment = $comment;

        return $this;
    }

    public function getTargetNaId(): ?int
    {
        return $this->targetNaId;
    }

    public function setTargetNaId(?int $targetNaId): self
    {
        $this->initialized['targetNaId'] = true;
        $this->targetNaId = $targetNaId;

        return $this;
    }

    public function getTargetObjectId(): ?int
    {
        return $this->targetObjectId;
    }

    public function setTargetObjectId(?int $targetObjectId): self
    {
        $this->initialized['targetObjectId'] = true;
        $this->targetObjectId = $targetObjectId;

        return $this;
    }

    public function getUserId(): ?string
    {
        return $this->userId;
    }

    public function setUserId(?string $userId): self
    {
        $this->initialized['userId'] = true;
        $this->userId = $userId;

        return $this;
    }

    public function getParentContributionId(): ?string
    {
        return $this->parentContributionId;
    }

    public function setParentContributionId(?string $parentContributionId): self
    {
        $this->initialized['parentContributionId'] = true;
        $this->parentContributionId = $parentContributionId;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;

        return $this;
    }
}
