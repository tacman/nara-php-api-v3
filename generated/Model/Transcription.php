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

class Transcription extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * The text of the tag, comment, or transcription entered by a user.
     *
     * @var string|null
     */
    protected $contribution;
    /**
     * Uniquely identifies a public contribution among other contributions of the same type.
     *
     * @var string|null
     */
    protected $contributionId;
    /**
     * Identifies the type of public contribution.
     *
     * @var string|null
     */
    protected $contributionType;
    /**
     * @var list<object>|null
     */
    protected $contributors;
    /**
     * Date and time the public contribution was created.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * Identifies the first version of a transcription or the comment being replied to.
     *
     * @var string|null
     */
    protected $parentContributionId;
    /**
     * Identifies the type of information stored on the record.
     *
     * @var string|null
     */
    protected $recordType;
    /**
     * Values needed to identify the description, authority, or digital object that is the target of this contribution.
     *
     * @var object|null
     */
    protected $target;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * The text of the tag, comment, or transcription entered by a user.
     */
    public function getContribution(): ?string
    {
        return $this->contribution;
    }

    /**
     * The text of the tag, comment, or transcription entered by a user.
     */
    public function setContribution(?string $contribution): self
    {
        $this->initialized['contribution'] = true;
        $this->contribution = $contribution;

        return $this;
    }

    /**
     * Uniquely identifies a public contribution among other contributions of the same type.
     */
    public function getContributionId(): ?string
    {
        return $this->contributionId;
    }

    /**
     * Uniquely identifies a public contribution among other contributions of the same type.
     */
    public function setContributionId(?string $contributionId): self
    {
        $this->initialized['contributionId'] = true;
        $this->contributionId = $contributionId;

        return $this;
    }

    /**
     * Identifies the type of public contribution.
     */
    public function getContributionType(): ?string
    {
        return $this->contributionType;
    }

    /**
     * Identifies the type of public contribution.
     */
    public function setContributionType(?string $contributionType): self
    {
        $this->initialized['contributionType'] = true;
        $this->contributionType = $contributionType;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getContributors(): ?array
    {
        return $this->contributors;
    }

    /**
     * @param list<object>|null $contributors
     */
    public function setContributors(?array $contributors): self
    {
        $this->initialized['contributors'] = true;
        $this->contributors = $contributors;

        return $this;
    }

    /**
     * Date and time the public contribution was created.
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    /**
     * Date and time the public contribution was created.
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * Identifies the first version of a transcription or the comment being replied to.
     */
    public function getParentContributionId(): ?string
    {
        return $this->parentContributionId;
    }

    /**
     * Identifies the first version of a transcription or the comment being replied to.
     */
    public function setParentContributionId(?string $parentContributionId): self
    {
        $this->initialized['parentContributionId'] = true;
        $this->parentContributionId = $parentContributionId;

        return $this;
    }

    /**
     * Identifies the type of information stored on the record.
     */
    public function getRecordType(): ?string
    {
        return $this->recordType;
    }

    /**
     * Identifies the type of information stored on the record.
     */
    public function setRecordType(?string $recordType): self
    {
        $this->initialized['recordType'] = true;
        $this->recordType = $recordType;

        return $this;
    }

    /**
     * Values needed to identify the description, authority, or digital object that is the target of this contribution.
     *
     * @return object|null
     */
    public function getTarget()
    {
        return $this->target;
    }

    /**
     * Values needed to identify the description, authority, or digital object that is the target of this contribution.
     *
     * @param object|null $target
     */
    public function setTarget($target): self
    {
        $this->initialized['target'] = true;
        $this->target = $target;

        return $this;
    }
}
