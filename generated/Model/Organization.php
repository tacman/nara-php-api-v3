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

class Organization extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Explanations or significant information regarding the organization, including information relevant to an understanding of its creation, mission, functions, program areas, activities, incumbents, administrative and operational hierarchy, relationships to other corporate bodies, relationships with superior organizations, and earlier or successor names. Establishes an appropriate context for understanding the records created by an organization.
     *
     * @var string|null
     */
    protected $administrativeHistoryNote;
    /**
     * Type of the primary authority used to control descriptive and entitic terms on archival materials.
     *
     * @var string|null
     */
    protected $authorityType;
    /**
     * @var list<object>|null
     */
    protected $jurisdictions;
    /**
     * A version of the authorized name of an authority that includes additional information such as dates or fuller forms of names.
     *
     * @var string|null
     */
    protected $heading;
    /**
     * Tracks the number and manner of relationships between organizations and other archival materials.
     *
     * @var object|null
     */
    protected $linkCounts;
    /**
     * National Archives Identifier.
     *
     * @var int|null
     */
    protected $naId;
    /**
     * @var list<object>|null
     */
    protected $organizationNames;
    /**
     * @var list<object>|null
     */
    protected $personalReferences;
    /**
     * @var list<string>|null
     */
    protected $programAreas;
    /**
     * Identifies the type of information stored on the record.
     *
     * @var string|null
     */
    protected $recordType;
    /**
     * @var list<string>|null
     */
    protected $sourceNotes;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Explanations or significant information regarding the organization, including information relevant to an understanding of its creation, mission, functions, program areas, activities, incumbents, administrative and operational hierarchy, relationships to other corporate bodies, relationships with superior organizations, and earlier or successor names. Establishes an appropriate context for understanding the records created by an organization.
     */
    public function getAdministrativeHistoryNote(): ?string
    {
        return $this->administrativeHistoryNote;
    }

    /**
     * Explanations or significant information regarding the organization, including information relevant to an understanding of its creation, mission, functions, program areas, activities, incumbents, administrative and operational hierarchy, relationships to other corporate bodies, relationships with superior organizations, and earlier or successor names. Establishes an appropriate context for understanding the records created by an organization.
     */
    public function setAdministrativeHistoryNote(?string $administrativeHistoryNote): self
    {
        $this->initialized['administrativeHistoryNote'] = true;
        $this->administrativeHistoryNote = $administrativeHistoryNote;

        return $this;
    }

    /**
     * Type of the primary authority used to control descriptive and entitic terms on archival materials.
     *
     * @return string|null
     */
    public function getAuthorityType()
    {
        return $this->authorityType;
    }

    /**
     * Type of the primary authority used to control descriptive and entitic terms on archival materials.
     *
     * @param string|null $authorityType
     */
    public function setAuthorityType($authorityType): self
    {
        $this->initialized['authorityType'] = true;
        $this->authorityType = $authorityType;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getJurisdictions(): ?array
    {
        return $this->jurisdictions;
    }

    /**
     * @param list<object>|null $jurisdictions
     */
    public function setJurisdictions(?array $jurisdictions): self
    {
        $this->initialized['jurisdictions'] = true;
        $this->jurisdictions = $jurisdictions;

        return $this;
    }

    /**
     * A version of the authorized name of an authority that includes additional information such as dates or fuller forms of names.
     */
    public function getHeading(): ?string
    {
        return $this->heading;
    }

    /**
     * A version of the authorized name of an authority that includes additional information such as dates or fuller forms of names.
     */
    public function setHeading(?string $heading): self
    {
        $this->initialized['heading'] = true;
        $this->heading = $heading;

        return $this;
    }

    /**
     * Tracks the number and manner of relationships between organizations and other archival materials.
     *
     * @return object|null
     */
    public function getLinkCounts()
    {
        return $this->linkCounts;
    }

    /**
     * Tracks the number and manner of relationships between organizations and other archival materials.
     *
     * @param object|null $linkCounts
     */
    public function setLinkCounts($linkCounts): self
    {
        $this->initialized['linkCounts'] = true;
        $this->linkCounts = $linkCounts;

        return $this;
    }

    /**
     * National Archives Identifier.
     */
    public function getNaId(): ?int
    {
        return $this->naId;
    }

    /**
     * National Archives Identifier.
     */
    public function setNaId(?int $naId): self
    {
        $this->initialized['naId'] = true;
        $this->naId = $naId;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getOrganizationNames(): ?array
    {
        return $this->organizationNames;
    }

    /**
     * @param list<object>|null $organizationNames
     */
    public function setOrganizationNames(?array $organizationNames): self
    {
        $this->initialized['organizationNames'] = true;
        $this->organizationNames = $organizationNames;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getPersonalReferences(): ?array
    {
        return $this->personalReferences;
    }

    /**
     * @param list<object>|null $personalReferences
     */
    public function setPersonalReferences(?array $personalReferences): self
    {
        $this->initialized['personalReferences'] = true;
        $this->personalReferences = $personalReferences;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getProgramAreas(): ?array
    {
        return $this->programAreas;
    }

    /**
     * @param list<string>|null $programAreas
     */
    public function setProgramAreas(?array $programAreas): self
    {
        $this->initialized['programAreas'] = true;
        $this->programAreas = $programAreas;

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
     * @return list<string>|null
     */
    public function getSourceNotes(): ?array
    {
        return $this->sourceNotes;
    }

    /**
     * @param list<string>|null $sourceNotes
     */
    public function setSourceNotes(?array $sourceNotes): self
    {
        $this->initialized['sourceNotes'] = true;
        $this->sourceNotes = $sourceNotes;

        return $this;
    }
}
