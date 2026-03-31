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

class UserUpdateBody extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var string|null
     */
    protected $actionNotes;
    /**
     * @var string|null
     */
    protected $adminUserId;
    /**
     * @var string|null
     */
    protected $email;
    /**
     * @var float|null
     */
    protected $justificationId;
    /**
     * @var string|null
     */
    protected $role;
    /**
     * @var string|null
     */
    protected $status;
    /**
     * @var string|null
     */
    protected $userName;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    public function getActionNotes(): ?string
    {
        return $this->actionNotes;
    }

    public function setActionNotes(?string $actionNotes): self
    {
        $this->initialized['actionNotes'] = true;
        $this->actionNotes = $actionNotes;

        return $this;
    }

    public function getAdminUserId(): ?string
    {
        return $this->adminUserId;
    }

    public function setAdminUserId(?string $adminUserId): self
    {
        $this->initialized['adminUserId'] = true;
        $this->adminUserId = $adminUserId;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;

        return $this;
    }

    public function getJustificationId(): ?float
    {
        return $this->justificationId;
    }

    public function setJustificationId(?float $justificationId): self
    {
        $this->initialized['justificationId'] = true;
        $this->justificationId = $justificationId;

        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): self
    {
        $this->initialized['role'] = true;
        $this->role = $role;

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

    public function getUserName(): ?string
    {
        return $this->userName;
    }

    public function setUserName(?string $userName): self
    {
        $this->initialized['userName'] = true;
        $this->userName = $userName;

        return $this;
    }
}
