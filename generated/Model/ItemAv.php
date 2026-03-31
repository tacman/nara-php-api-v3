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

class ItemAv extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var list<object>|null
     */
    protected $broadcastDates;
    /**
     * The identification of the production or pre-production stage of audiovisual materials (motion pictures, sound recordings or video recordings).
     *
     * @var string|null
     */
    protected $editStatus;
    /**
     * @var list<object>|null
     */
    protected $physicalOccurrences;
    /**
     * The alphabetic or numeric identifier for a part or section of a production series. Parts or sections refer to segments, such as individual episodes, in a production series. The word "series" is used in a non-archival sense.  It specifically refers to motion pictures or videotapes produced as a series, such as a television series or movie serials.
     *
     * @var string|null
     */
    protected $productionSeriesNumber;
    /**
     * The title of a part or section of a production series.  Parts or sections refer to segments, such as individual episodes, in a production series. The word "series" is used in a non-archival sense. It specifically refers to motion pictures, sound recordings, or videotapes produced as a series, such as a television series or movie serials.
     *
     * @var string|null
     */
    protected $productionSeriesSubtitle;
    /**
     * The name of a production series to which an audiovisual item belongs. The word "series" is used in a non-archival sense. It specifically refers to motion pictures, sound recordings, or videotapes produced as a series, such as a television series or movie serials.
     *
     * @var string|null
     */
    protected $productionSeriesTitle;
    /**
     * The date on which the audiovisual item was released for distribution.
     *
     * @var object|null
     */
    protected $releaseDate;
    /**
     * A shot-by-shot description of a film or video.
     *
     * @var string|null
     */
    protected $shotList;
    /**
     * The identification of the sound characteristics (absence or presence of sound) of audiovisual materials.
     *
     * @var string|null
     */
    protected $soundType;
    /**
     * The unique identifier assigned to a group of archival materials that have been transferred into the legal custody of NARA.  Links the description of the archival materials and their acquisition/accession documentation.
     *
     * @var string|null
     */
    protected $accessionNumber;
    /**
     * The indication of, explicit markings for, and detailed notes regarding access restrictions on the archival materials.  Alerts users if access to the archival materials may be restricted.
     *
     * @var object|null
     */
    protected $accessRestriction;
    /**
     * Identifiable and otherwise relevant information about archival control groups or hierarchical description levels that are parents or more distant ancestors to this file unit.
     *
     * @var list<mixed>|null
     */
    protected $ancestors;
    /**
     * Indicates if a file unit or series is audio-visual in nature.
     *
     * @var bool|null
     */
    protected $audiovisual;
    /**
     * The beginning number of the Congress during which the archival materials were created.
     *
     * @var int|null
     */
    protected $beginCongress;
    /**
     * @var list<mixed>|null
     */
    protected $contributors;
    /**
     * @var list<object>|null
     */
    protected $copyrightDates;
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
     * The description of the custodial history for the archival materials from the time of their creation to the time of their accessioning by NARA. This information may be particularly important for personal papers, donated materials, and Federal records that do not come to NARA through the regular government records transfer process. Provides information on any changes of ownership or breaks in the government chain-of-custody that may impact the interpretation of the archival materials or are significant for ensuring their authenticity and integrity.
     *
     * @var string|null
     */
    protected $custodialHistoryNote;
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
     * The archival control group level (record group or collection) or hierarchical description level (series, file unit, or item) of the archival materials.
     *
     * @var string|null
     */
    protected $levelOfDescription;
    /**
     * @var list<object>|null
     */
    protected $digitalObjects;
    /**
     * The last number of the Congress during which the archival materials were created.
     *
     * @var int|null
     */
    protected $endCongress;
    /**
     * @var list<string>|null
     */
    protected $generalNotes;
    /**
     * @var list<string>|null
     */
    protected $generalRecordsTypes;
    /**
     * @var list<string>|null
     */
    protected $internalTransferNumbers;
    /**
     * @var list<string>|null
     */
    protected $languages;
    /**
     * The identifier that a NARA custodial unit specifies to be used to request archival materials in the unit's custody.
     *
     * @var string|null
     */
    protected $localIdentifier;
    /**
     * @var list<object>|null
     */
    protected $microformPublications;
    /**
     * National Archives Identifier.
     *
     * @var int|null
     */
    protected $naId;
    /**
     * @var list<object>|null
     */
    protected $onlineResources;
    /**
     * @var list<string>|null
     */
    protected $otherTitles;
    /**
     * Specifies the an association of a archival record with a political party.
     *
     * @var string|null
     */
    protected $partyDesignation;
    /**
     * @var list<object>|null
     */
    protected $productionDates;
    /**
     * @var list<string>|null
     */
    protected $recordsCenterTransferNumbers;
    /**
     * Identifies the type of information stored on the record.
     *
     * @var string|null
     */
    protected $recordType;
    /**
     * The level of detail in cartographic or architectural documents expressed as a numerical ratio to one, which may have been computed from the verbal or bar scales included on the materials.
     *
     * @var string|null
     */
    protected $scaleNote;
    /**
     * The description of the breadth and depth of the record group, collection, or archival materials.
     *
     * @var string|null
     */
    protected $scopeAndContentNote;
    /**
     * @var list<mixed>|null
     */
    protected $subjects;
    /**
     * The secondary name in the formal title of the item, usually indicated by punctuation such as a colon or brackets.
     *
     * @var string|null
     */
    protected $subtitle;
    /**
     * The name assigned to the record group, collection, or archival materials.
     *
     * @var string|null
     */
    protected $title;
    /**
     * Significant information regarding the internal transfer of archival materials from one NARA unit to another. This type of information is particularly important for archival materials that have been regionalized. Provides clarification needed to understand Internal Transfer Number or Records Center Transfer Number.
     *
     * @var string|null
     */
    protected $transferNote;
    /**
     * Provides information and status about restrictions on use of archival materials.
     *
     * @var object|null
     */
    protected $useRestriction;
    /**
     * @var list<object>|null
     */
    protected $variantControlNumbers;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * @return list<object>|null
     */
    public function getBroadcastDates(): ?array
    {
        return $this->broadcastDates;
    }

    /**
     * @param list<object>|null $broadcastDates
     */
    public function setBroadcastDates(?array $broadcastDates): self
    {
        $this->initialized['broadcastDates'] = true;
        $this->broadcastDates = $broadcastDates;

        return $this;
    }

    /**
     * The identification of the production or pre-production stage of audiovisual materials (motion pictures, sound recordings or video recordings).
     */
    public function getEditStatus(): ?string
    {
        return $this->editStatus;
    }

    /**
     * The identification of the production or pre-production stage of audiovisual materials (motion pictures, sound recordings or video recordings).
     */
    public function setEditStatus(?string $editStatus): self
    {
        $this->initialized['editStatus'] = true;
        $this->editStatus = $editStatus;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getPhysicalOccurrences(): ?array
    {
        return $this->physicalOccurrences;
    }

    /**
     * @param list<object>|null $physicalOccurrences
     */
    public function setPhysicalOccurrences(?array $physicalOccurrences): self
    {
        $this->initialized['physicalOccurrences'] = true;
        $this->physicalOccurrences = $physicalOccurrences;

        return $this;
    }

    /**
     * The alphabetic or numeric identifier for a part or section of a production series. Parts or sections refer to segments, such as individual episodes, in a production series. The word "series" is used in a non-archival sense.  It specifically refers to motion pictures or videotapes produced as a series, such as a television series or movie serials.
     */
    public function getProductionSeriesNumber(): ?string
    {
        return $this->productionSeriesNumber;
    }

    /**
     * The alphabetic or numeric identifier for a part or section of a production series. Parts or sections refer to segments, such as individual episodes, in a production series. The word "series" is used in a non-archival sense.  It specifically refers to motion pictures or videotapes produced as a series, such as a television series or movie serials.
     */
    public function setProductionSeriesNumber(?string $productionSeriesNumber): self
    {
        $this->initialized['productionSeriesNumber'] = true;
        $this->productionSeriesNumber = $productionSeriesNumber;

        return $this;
    }

    /**
     * The title of a part or section of a production series.  Parts or sections refer to segments, such as individual episodes, in a production series. The word "series" is used in a non-archival sense. It specifically refers to motion pictures, sound recordings, or videotapes produced as a series, such as a television series or movie serials.
     */
    public function getProductionSeriesSubtitle(): ?string
    {
        return $this->productionSeriesSubtitle;
    }

    /**
     * The title of a part or section of a production series.  Parts or sections refer to segments, such as individual episodes, in a production series. The word "series" is used in a non-archival sense. It specifically refers to motion pictures, sound recordings, or videotapes produced as a series, such as a television series or movie serials.
     */
    public function setProductionSeriesSubtitle(?string $productionSeriesSubtitle): self
    {
        $this->initialized['productionSeriesSubtitle'] = true;
        $this->productionSeriesSubtitle = $productionSeriesSubtitle;

        return $this;
    }

    /**
     * The name of a production series to which an audiovisual item belongs. The word "series" is used in a non-archival sense. It specifically refers to motion pictures, sound recordings, or videotapes produced as a series, such as a television series or movie serials.
     */
    public function getProductionSeriesTitle(): ?string
    {
        return $this->productionSeriesTitle;
    }

    /**
     * The name of a production series to which an audiovisual item belongs. The word "series" is used in a non-archival sense. It specifically refers to motion pictures, sound recordings, or videotapes produced as a series, such as a television series or movie serials.
     */
    public function setProductionSeriesTitle(?string $productionSeriesTitle): self
    {
        $this->initialized['productionSeriesTitle'] = true;
        $this->productionSeriesTitle = $productionSeriesTitle;

        return $this;
    }

    /**
     * The date on which the audiovisual item was released for distribution.
     *
     * @return object|null
     */
    public function getReleaseDate()
    {
        return $this->releaseDate;
    }

    /**
     * The date on which the audiovisual item was released for distribution.
     *
     * @param object|null $releaseDate
     */
    public function setReleaseDate($releaseDate): self
    {
        $this->initialized['releaseDate'] = true;
        $this->releaseDate = $releaseDate;

        return $this;
    }

    /**
     * A shot-by-shot description of a film or video.
     */
    public function getShotList(): ?string
    {
        return $this->shotList;
    }

    /**
     * A shot-by-shot description of a film or video.
     */
    public function setShotList(?string $shotList): self
    {
        $this->initialized['shotList'] = true;
        $this->shotList = $shotList;

        return $this;
    }

    /**
     * The identification of the sound characteristics (absence or presence of sound) of audiovisual materials.
     */
    public function getSoundType(): ?string
    {
        return $this->soundType;
    }

    /**
     * The identification of the sound characteristics (absence or presence of sound) of audiovisual materials.
     */
    public function setSoundType(?string $soundType): self
    {
        $this->initialized['soundType'] = true;
        $this->soundType = $soundType;

        return $this;
    }

    /**
     * The unique identifier assigned to a group of archival materials that have been transferred into the legal custody of NARA.  Links the description of the archival materials and their acquisition/accession documentation.
     */
    public function getAccessionNumber(): ?string
    {
        return $this->accessionNumber;
    }

    /**
     * The unique identifier assigned to a group of archival materials that have been transferred into the legal custody of NARA.  Links the description of the archival materials and their acquisition/accession documentation.
     */
    public function setAccessionNumber(?string $accessionNumber): self
    {
        $this->initialized['accessionNumber'] = true;
        $this->accessionNumber = $accessionNumber;

        return $this;
    }

    /**
     * The indication of, explicit markings for, and detailed notes regarding access restrictions on the archival materials.  Alerts users if access to the archival materials may be restricted.
     *
     * @return object|null
     */
    public function getAccessRestriction()
    {
        return $this->accessRestriction;
    }

    /**
     * The indication of, explicit markings for, and detailed notes regarding access restrictions on the archival materials.  Alerts users if access to the archival materials may be restricted.
     *
     * @param object|null $accessRestriction
     */
    public function setAccessRestriction($accessRestriction): self
    {
        $this->initialized['accessRestriction'] = true;
        $this->accessRestriction = $accessRestriction;

        return $this;
    }

    /**
     * Identifiable and otherwise relevant information about archival control groups or hierarchical description levels that are parents or more distant ancestors to this file unit.
     *
     * @return list<mixed>|null
     */
    public function getAncestors(): ?array
    {
        return $this->ancestors;
    }

    /**
     * Identifiable and otherwise relevant information about archival control groups or hierarchical description levels that are parents or more distant ancestors to this file unit.
     *
     * @param list<mixed>|null $ancestors
     */
    public function setAncestors(?array $ancestors): self
    {
        $this->initialized['ancestors'] = true;
        $this->ancestors = $ancestors;

        return $this;
    }

    /**
     * Indicates if a file unit or series is audio-visual in nature.
     */
    public function getAudiovisual(): ?bool
    {
        return $this->audiovisual;
    }

    /**
     * Indicates if a file unit or series is audio-visual in nature.
     */
    public function setAudiovisual(?bool $audiovisual): self
    {
        $this->initialized['audiovisual'] = true;
        $this->audiovisual = $audiovisual;

        return $this;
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
     * @return list<mixed>|null
     */
    public function getContributors(): ?array
    {
        return $this->contributors;
    }

    /**
     * @param list<mixed>|null $contributors
     */
    public function setContributors(?array $contributors): self
    {
        $this->initialized['contributors'] = true;
        $this->contributors = $contributors;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getCopyrightDates(): ?array
    {
        return $this->copyrightDates;
    }

    /**
     * @param list<object>|null $copyrightDates
     */
    public function setCopyrightDates(?array $copyrightDates): self
    {
        $this->initialized['copyrightDates'] = true;
        $this->copyrightDates = $copyrightDates;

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
     * The description of the custodial history for the archival materials from the time of their creation to the time of their accessioning by NARA. This information may be particularly important for personal papers, donated materials, and Federal records that do not come to NARA through the regular government records transfer process. Provides information on any changes of ownership or breaks in the government chain-of-custody that may impact the interpretation of the archival materials or are significant for ensuring their authenticity and integrity.
     */
    public function getCustodialHistoryNote(): ?string
    {
        return $this->custodialHistoryNote;
    }

    /**
     * The description of the custodial history for the archival materials from the time of their creation to the time of their accessioning by NARA. This information may be particularly important for personal papers, donated materials, and Federal records that do not come to NARA through the regular government records transfer process. Provides information on any changes of ownership or breaks in the government chain-of-custody that may impact the interpretation of the archival materials or are significant for ensuring their authenticity and integrity.
     */
    public function setCustodialHistoryNote(?string $custodialHistoryNote): self
    {
        $this->initialized['custodialHistoryNote'] = true;
        $this->custodialHistoryNote = $custodialHistoryNote;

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
     * @return list<object>|null
     */
    public function getDigitalObjects(): ?array
    {
        return $this->digitalObjects;
    }

    /**
     * @param list<object>|null $digitalObjects
     */
    public function setDigitalObjects(?array $digitalObjects): self
    {
        $this->initialized['digitalObjects'] = true;
        $this->digitalObjects = $digitalObjects;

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
     * @return list<string>|null
     */
    public function getGeneralNotes(): ?array
    {
        return $this->generalNotes;
    }

    /**
     * @param list<string>|null $generalNotes
     */
    public function setGeneralNotes(?array $generalNotes): self
    {
        $this->initialized['generalNotes'] = true;
        $this->generalNotes = $generalNotes;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getGeneralRecordsTypes(): ?array
    {
        return $this->generalRecordsTypes;
    }

    /**
     * @param list<string>|null $generalRecordsTypes
     */
    public function setGeneralRecordsTypes(?array $generalRecordsTypes): self
    {
        $this->initialized['generalRecordsTypes'] = true;
        $this->generalRecordsTypes = $generalRecordsTypes;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getInternalTransferNumbers(): ?array
    {
        return $this->internalTransferNumbers;
    }

    /**
     * @param list<string>|null $internalTransferNumbers
     */
    public function setInternalTransferNumbers(?array $internalTransferNumbers): self
    {
        $this->initialized['internalTransferNumbers'] = true;
        $this->internalTransferNumbers = $internalTransferNumbers;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getLanguages(): ?array
    {
        return $this->languages;
    }

    /**
     * @param list<string>|null $languages
     */
    public function setLanguages(?array $languages): self
    {
        $this->initialized['languages'] = true;
        $this->languages = $languages;

        return $this;
    }

    /**
     * The identifier that a NARA custodial unit specifies to be used to request archival materials in the unit's custody.
     */
    public function getLocalIdentifier(): ?string
    {
        return $this->localIdentifier;
    }

    /**
     * The identifier that a NARA custodial unit specifies to be used to request archival materials in the unit's custody.
     */
    public function setLocalIdentifier(?string $localIdentifier): self
    {
        $this->initialized['localIdentifier'] = true;
        $this->localIdentifier = $localIdentifier;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getMicroformPublications(): ?array
    {
        return $this->microformPublications;
    }

    /**
     * @param list<object>|null $microformPublications
     */
    public function setMicroformPublications(?array $microformPublications): self
    {
        $this->initialized['microformPublications'] = true;
        $this->microformPublications = $microformPublications;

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
    public function getOnlineResources(): ?array
    {
        return $this->onlineResources;
    }

    /**
     * @param list<object>|null $onlineResources
     */
    public function setOnlineResources(?array $onlineResources): self
    {
        $this->initialized['onlineResources'] = true;
        $this->onlineResources = $onlineResources;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getOtherTitles(): ?array
    {
        return $this->otherTitles;
    }

    /**
     * @param list<string>|null $otherTitles
     */
    public function setOtherTitles(?array $otherTitles): self
    {
        $this->initialized['otherTitles'] = true;
        $this->otherTitles = $otherTitles;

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
     * @return list<object>|null
     */
    public function getProductionDates(): ?array
    {
        return $this->productionDates;
    }

    /**
     * @param list<object>|null $productionDates
     */
    public function setProductionDates(?array $productionDates): self
    {
        $this->initialized['productionDates'] = true;
        $this->productionDates = $productionDates;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getRecordsCenterTransferNumbers(): ?array
    {
        return $this->recordsCenterTransferNumbers;
    }

    /**
     * @param list<string>|null $recordsCenterTransferNumbers
     */
    public function setRecordsCenterTransferNumbers(?array $recordsCenterTransferNumbers): self
    {
        $this->initialized['recordsCenterTransferNumbers'] = true;
        $this->recordsCenterTransferNumbers = $recordsCenterTransferNumbers;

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
     * The level of detail in cartographic or architectural documents expressed as a numerical ratio to one, which may have been computed from the verbal or bar scales included on the materials.
     */
    public function getScaleNote(): ?string
    {
        return $this->scaleNote;
    }

    /**
     * The level of detail in cartographic or architectural documents expressed as a numerical ratio to one, which may have been computed from the verbal or bar scales included on the materials.
     */
    public function setScaleNote(?string $scaleNote): self
    {
        $this->initialized['scaleNote'] = true;
        $this->scaleNote = $scaleNote;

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
     * @return list<mixed>|null
     */
    public function getSubjects(): ?array
    {
        return $this->subjects;
    }

    /**
     * @param list<mixed>|null $subjects
     */
    public function setSubjects(?array $subjects): self
    {
        $this->initialized['subjects'] = true;
        $this->subjects = $subjects;

        return $this;
    }

    /**
     * The secondary name in the formal title of the item, usually indicated by punctuation such as a colon or brackets.
     */
    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }

    /**
     * The secondary name in the formal title of the item, usually indicated by punctuation such as a colon or brackets.
     */
    public function setSubtitle(?string $subtitle): self
    {
        $this->initialized['subtitle'] = true;
        $this->subtitle = $subtitle;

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

    /**
     * Significant information regarding the internal transfer of archival materials from one NARA unit to another. This type of information is particularly important for archival materials that have been regionalized. Provides clarification needed to understand Internal Transfer Number or Records Center Transfer Number.
     */
    public function getTransferNote(): ?string
    {
        return $this->transferNote;
    }

    /**
     * Significant information regarding the internal transfer of archival materials from one NARA unit to another. This type of information is particularly important for archival materials that have been regionalized. Provides clarification needed to understand Internal Transfer Number or Records Center Transfer Number.
     */
    public function setTransferNote(?string $transferNote): self
    {
        $this->initialized['transferNote'] = true;
        $this->transferNote = $transferNote;

        return $this;
    }

    /**
     * Provides information and status about restrictions on use of archival materials.
     *
     * @return object|null
     */
    public function getUseRestriction()
    {
        return $this->useRestriction;
    }

    /**
     * Provides information and status about restrictions on use of archival materials.
     *
     * @param object|null $useRestriction
     */
    public function setUseRestriction($useRestriction): self
    {
        $this->initialized['useRestriction'] = true;
        $this->useRestriction = $useRestriction;

        return $this;
    }

    /**
     * @return list<object>|null
     */
    public function getVariantControlNumbers(): ?array
    {
        return $this->variantControlNumbers;
    }

    /**
     * @param list<object>|null $variantControlNumbers
     */
    public function setVariantControlNumbers(?array $variantControlNumbers): self
    {
        $this->initialized['variantControlNumbers'] = true;
        $this->variantControlNumbers = $variantControlNumbers;

        return $this;
    }
}
