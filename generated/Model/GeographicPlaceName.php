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

class GeographicPlaceName extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Type of the primary authority used to control descriptive and entitic terms on archival materials.
     *
     * @var string|null
     */
    protected $authorityType;
    /**
     * @var list<object>|null
     */
    protected $broaderTerms;
    /**
     * Indicates the position of the place, expressed in degrees/minutes/seconds in accor. Latitude is the angular distance north or south of the equator, measured along a meridian. Longitude is the angular distance east or west of the Prime Meridian, which runs through Greenwich, England. Meridians are imaginary north-south lines on the Earth's surface that connect both geographic poles, used to measure longitude.
     *
     * @var string|null
     */
    protected $coordinates;
    /**
     * A version of the authorized name of an authority that includes additional information such as dates or fuller forms of names.
     *
     * @var string|null
     */
    protected $heading;
    /**
     * The number assigned by the organization that created or distributed an imported authority record. It provides traceability for an imported authority record back to the original external source.
     *
     * @var string|null
     */
    protected $importRecordControlNumber;
    /**
     * Tracks the number and manner of the relationships to a geographic place name authority record.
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
    protected $narrowerTerms;
    /**
     * @var list<object>|null
     */
    protected $relatedTerms;
    /**
     * External authority source that provided the authority record.
     *
     * @var string|null
     */
    protected $recordSource;
    /**
     * Identifies the type of information stored on the record.
     *
     * @var string|null
     */
    protected $recordType;
    /**
     * A note explaining the coverage, specialized usage, and/or rules for assigning the authority.
     *
     * @var string|null
     */
    protected $scopeNote;
    /**
     * @var list<string>|null
     */
    protected $sourceNotes;
    /**
     * @var list<string>|null
     */
    protected $useFor;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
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
    public function getBroaderTerms(): ?array
    {
        return $this->broaderTerms;
    }

    /**
     * @param list<object>|null $broaderTerms
     */
    public function setBroaderTerms(?array $broaderTerms): self
    {
        $this->initialized['broaderTerms'] = true;
        $this->broaderTerms = $broaderTerms;

        return $this;
    }

    /**
     * Indicates the position of the place, expressed in degrees/minutes/seconds in accor. Latitude is the angular distance north or south of the equator, measured along a meridian. Longitude is the angular distance east or west of the Prime Meridian, which runs through Greenwich, England. Meridians are imaginary north-south lines on the Earth's surface that connect both geographic poles, used to measure longitude.
     */
    public function getCoordinates(): ?string
    {
        return $this->coordinates;
    }

    /**
     * Indicates the position of the place, expressed in degrees/minutes/seconds in accor. Latitude is the angular distance north or south of the equator, measured along a meridian. Longitude is the angular distance east or west of the Prime Meridian, which runs through Greenwich, England. Meridians are imaginary north-south lines on the Earth's surface that connect both geographic poles, used to measure longitude.
     */
    public function setCoordinates(?string $coordinates): self
    {
        $this->initialized['coordinates'] = true;
        $this->coordinates = $coordinates;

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
     * The number assigned by the organization that created or distributed an imported authority record. It provides traceability for an imported authority record back to the original external source.
     */
    public function getImportRecordControlNumber(): ?string
    {
        return $this->importRecordControlNumber;
    }

    /**
     * The number assigned by the organization that created or distributed an imported authority record. It provides traceability for an imported authority record back to the original external source.
     */
    public function setImportRecordControlNumber(?string $importRecordControlNumber): self
    {
        $this->initialized['importRecordControlNumber'] = true;
        $this->importRecordControlNumber = $importRecordControlNumber;

        return $this;
    }

    /**
     * Tracks the number and manner of the relationships to a geographic place name authority record.
     *
     * @return object|null
     */
    public function getLinkCounts()
    {
        return $this->linkCounts;
    }

    /**
     * Tracks the number and manner of the relationships to a geographic place name authority record.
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
    public function getNarrowerTerms(): ?array
    {
        return $this->narrowerTerms;
    }

    /**
     * @param list<object>|null $narrowerTerms
     */
    public function setNarrowerTerms(?array $narrowerTerms): self
    {
        $this->initialized['narrowerTerms'] = true;
        $this->narrowerTerms = $narrowerTerms;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getRelatedTerms(): ?array
    {
        return $this->relatedTerms;
    }

    /**
     * @param list<object>|null $relatedTerms
     */
    public function setRelatedTerms(?array $relatedTerms): self
    {
        $this->initialized['relatedTerms'] = true;
        $this->relatedTerms = $relatedTerms;

        return $this;
    }

    /**
     * External authority source that provided the authority record.
     */
    public function getRecordSource(): ?string
    {
        return $this->recordSource;
    }

    /**
     * External authority source that provided the authority record.
     */
    public function setRecordSource(?string $recordSource): self
    {
        $this->initialized['recordSource'] = true;
        $this->recordSource = $recordSource;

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
     * A note explaining the coverage, specialized usage, and/or rules for assigning the authority.
     */
    public function getScopeNote(): ?string
    {
        return $this->scopeNote;
    }

    /**
     * A note explaining the coverage, specialized usage, and/or rules for assigning the authority.
     */
    public function setScopeNote(?string $scopeNote): self
    {
        $this->initialized['scopeNote'] = true;
        $this->scopeNote = $scopeNote;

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

    /**
     * @return list<string>|null
     */
    public function getUseFor(): ?array
    {
        return $this->useFor;
    }

    /**
     * @param list<string>|null $useFor
     */
    public function setUseFor(?array $useFor): self
    {
        $this->initialized['useFor'] = true;
        $this->useFor = $useFor;

        return $this;
    }
}
