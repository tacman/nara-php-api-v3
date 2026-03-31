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

class RecordGroup extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * The beginning number of the Congress during which the archival materials were created.
     *
     * @var int|null
     */
    protected $beginCongress;
    /**
     * The end of the time period covered by the subject(s) of the archival materials.
     *
     * @var object|null
     */
    protected $coverageEndDate;
    /**
     * The beginning of the time period covered by the subject(s) of the archival materials.
     *
     * @var object|null
     */
    protected $coverageStartDate;
    /**
     * Defines which office within NARA owns or is the custodian of the archival record.
     *
     * @var object|null
     */
    protected $dataControlGroup;
    /**
     * The explanation of various dates or predominant bulk dates or gaps in the archival materials.
     *
     * @var string|null
     */
    protected $dateNote;
    /**
     * The last number of the Congress during which the archival materials were created.
     *
     * @var int|null
     */
    protected $endCongress;
    /**
     * @var list<object>|null
     */
    protected $findingAids;
    /**
     * A list of naId values that were previously a part of the archival control group.
     *
     * @var list<int>|null
     */
    protected $formerlyContained;
    /**
     * The ending date on which the record group, collection, series, or item was created, maintained, or accumulated by the creator.
     *
     * @var object|null
     */
    protected $inclusiveEndDate;
    /**
     * The beginning date on which the record group, collection, series, or item was created, maintained, or accumulated by the creator.
     *
     * @var object|null
     */
    protected $inclusiveStartDate;
    /**
     * The archival control group level (record group or collection) or hierarchical description level (series, file unit, or item) of the archival materials.
     *
     * @var string|null
     */
    protected $levelOfDescription;
    /**
     * National Archives Identifier.
     *
     * @var int|null
     */
    protected $naId;
    /**
     * Specifies the an association of a archival record with a political party.
     *
     * @var string|null
     */
    protected $partyDesignation;
    /**
     * The unique number assigned to a record group.
     *
     * @var int|null
     */
    protected $recordGroupNumber;
    /**
     * Identifies the type of information stored on the record.
     *
     * @var string|null
     */
    protected $recordType;
    /**
     * @var list<object>|null
     */
    protected $referenceUnits;
    /**
     * The description of the breadth and depth of the record group, collection, or archival materials.
     *
     * @var string|null
     */
    protected $scopeAndContentNote;
    /**
     * Number of series within the archival control group.
     *
     * @var int|null
     */
    protected $seriesCount;
    /**
     * The name assigned to the record group, collection, or archival materials.
     *
     * @var string|null
     */
    protected $title;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * The beginning number of the Congress during which the archival materials were created.
     */
    public function getBeginCongress(): ?int
    {
        return $this->beginCongress;
    }

    /**
     * The beginning number of the Congress during which the archival materials were created.
     */
    public function setBeginCongress(?int $beginCongress): self
    {
        $this->initialized['beginCongress'] = true;
        $this->beginCongress = $beginCongress;

        return $this;
    }

    /**
     * The end of the time period covered by the subject(s) of the archival materials.
     *
     * @return object|null
     */
    public function getCoverageEndDate()
    {
        return $this->coverageEndDate;
    }

    /**
     * The end of the time period covered by the subject(s) of the archival materials.
     *
     * @param object|null $coverageEndDate
     */
    public function setCoverageEndDate($coverageEndDate): self
    {
        $this->initialized['coverageEndDate'] = true;
        $this->coverageEndDate = $coverageEndDate;

        return $this;
    }

    /**
     * The beginning of the time period covered by the subject(s) of the archival materials.
     *
     * @return object|null
     */
    public function getCoverageStartDate()
    {
        return $this->coverageStartDate;
    }

    /**
     * The beginning of the time period covered by the subject(s) of the archival materials.
     *
     * @param object|null $coverageStartDate
     */
    public function setCoverageStartDate($coverageStartDate): self
    {
        $this->initialized['coverageStartDate'] = true;
        $this->coverageStartDate = $coverageStartDate;

        return $this;
    }

    /**
     * Defines which office within NARA owns or is the custodian of the archival record.
     *
     * @return object|null
     */
    public function getDataControlGroup()
    {
        return $this->dataControlGroup;
    }

    /**
     * Defines which office within NARA owns or is the custodian of the archival record.
     *
     * @param object|null $dataControlGroup
     */
    public function setDataControlGroup($dataControlGroup): self
    {
        $this->initialized['dataControlGroup'] = true;
        $this->dataControlGroup = $dataControlGroup;

        return $this;
    }

    /**
     * The explanation of various dates or predominant bulk dates or gaps in the archival materials.
     */
    public function getDateNote(): ?string
    {
        return $this->dateNote;
    }

    /**
     * The explanation of various dates or predominant bulk dates or gaps in the archival materials.
     */
    public function setDateNote(?string $dateNote): self
    {
        $this->initialized['dateNote'] = true;
        $this->dateNote = $dateNote;

        return $this;
    }

    /**
     * The last number of the Congress during which the archival materials were created.
     */
    public function getEndCongress(): ?int
    {
        return $this->endCongress;
    }

    /**
     * The last number of the Congress during which the archival materials were created.
     */
    public function setEndCongress(?int $endCongress): self
    {
        $this->initialized['endCongress'] = true;
        $this->endCongress = $endCongress;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getFindingAids(): ?array
    {
        return $this->findingAids;
    }

    /**
     * @param list<object>|null $findingAids
     */
    public function setFindingAids(?array $findingAids): self
    {
        $this->initialized['findingAids'] = true;
        $this->findingAids = $findingAids;

        return $this;
    }

    /**
     * A list of naId values that were previously a part of the archival control group.
     *
     * @return list<int>|null
     */
    public function getFormerlyContained(): ?array
    {
        return $this->formerlyContained;
    }

    /**
     * A list of naId values that were previously a part of the archival control group.
     *
     * @param list<int>|null $formerlyContained
     */
    public function setFormerlyContained(?array $formerlyContained): self
    {
        $this->initialized['formerlyContained'] = true;
        $this->formerlyContained = $formerlyContained;

        return $this;
    }

    /**
     * The ending date on which the record group, collection, series, or item was created, maintained, or accumulated by the creator.
     *
     * @return object|null
     */
    public function getInclusiveEndDate()
    {
        return $this->inclusiveEndDate;
    }

    /**
     * The ending date on which the record group, collection, series, or item was created, maintained, or accumulated by the creator.
     *
     * @param object|null $inclusiveEndDate
     */
    public function setInclusiveEndDate($inclusiveEndDate): self
    {
        $this->initialized['inclusiveEndDate'] = true;
        $this->inclusiveEndDate = $inclusiveEndDate;

        return $this;
    }

    /**
     * The beginning date on which the record group, collection, series, or item was created, maintained, or accumulated by the creator.
     *
     * @return object|null
     */
    public function getInclusiveStartDate()
    {
        return $this->inclusiveStartDate;
    }

    /**
     * The beginning date on which the record group, collection, series, or item was created, maintained, or accumulated by the creator.
     *
     * @param object|null $inclusiveStartDate
     */
    public function setInclusiveStartDate($inclusiveStartDate): self
    {
        $this->initialized['inclusiveStartDate'] = true;
        $this->inclusiveStartDate = $inclusiveStartDate;

        return $this;
    }

    /**
     * The archival control group level (record group or collection) or hierarchical description level (series, file unit, or item) of the archival materials.
     */
    public function getLevelOfDescription(): ?string
    {
        return $this->levelOfDescription;
    }

    /**
     * The archival control group level (record group or collection) or hierarchical description level (series, file unit, or item) of the archival materials.
     */
    public function setLevelOfDescription(?string $levelOfDescription): self
    {
        $this->initialized['levelOfDescription'] = true;
        $this->levelOfDescription = $levelOfDescription;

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
     * Specifies the an association of a archival record with a political party.
     */
    public function getPartyDesignation(): ?string
    {
        return $this->partyDesignation;
    }

    /**
     * Specifies the an association of a archival record with a political party.
     */
    public function setPartyDesignation(?string $partyDesignation): self
    {
        $this->initialized['partyDesignation'] = true;
        $this->partyDesignation = $partyDesignation;

        return $this;
    }

    /**
     * The unique number assigned to a record group.
     */
    public function getRecordGroupNumber(): ?int
    {
        return $this->recordGroupNumber;
    }

    /**
     * The unique number assigned to a record group.
     */
    public function setRecordGroupNumber(?int $recordGroupNumber): self
    {
        $this->initialized['recordGroupNumber'] = true;
        $this->recordGroupNumber = $recordGroupNumber;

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
     * @return list<object>|null
     */
    public function getReferenceUnits(): ?array
    {
        return $this->referenceUnits;
    }

    /**
     * @param list<object>|null $referenceUnits
     */
    public function setReferenceUnits(?array $referenceUnits): self
    {
        $this->initialized['referenceUnits'] = true;
        $this->referenceUnits = $referenceUnits;

        return $this;
    }

    /**
     * The description of the breadth and depth of the record group, collection, or archival materials.
     */
    public function getScopeAndContentNote(): ?string
    {
        return $this->scopeAndContentNote;
    }

    /**
     * The description of the breadth and depth of the record group, collection, or archival materials.
     */
    public function setScopeAndContentNote(?string $scopeAndContentNote): self
    {
        $this->initialized['scopeAndContentNote'] = true;
        $this->scopeAndContentNote = $scopeAndContentNote;

        return $this;
    }

    /**
     * Number of series within the archival control group.
     */
    public function getSeriesCount(): ?int
    {
        return $this->seriesCount;
    }

    /**
     * Number of series within the archival control group.
     */
    public function setSeriesCount(?int $seriesCount): self
    {
        $this->initialized['seriesCount'] = true;
        $this->seriesCount = $seriesCount;

        return $this;
    }

    /**
     * The name assigned to the record group, collection, or archival materials.
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * The name assigned to the record group, collection, or archival materials.
     */
    public function setTitle(?string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;

        return $this;
    }
}
