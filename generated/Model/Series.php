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

class Series extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var list<string>|null
     */
    protected $accessionNumbers;
    /**
     * The indication of, explicit markings for, and detailed notes regarding access restrictions on the archival materials.  Alerts users if access to the archival materials may be restricted.
     *
     * @var object|null
     */
    protected $accessRestriction;
    /**
     * Identifiable and otherwise relevant information about archival control groups that are parents or more distant ancestors to this series.
     *
     * @var list<mixed>|null
     */
    protected $ancestors;
    /**
     * The pattern or ordering sequence, such as alphabetical or chronological, of the archival material.  Helps users locate particular archival materials within a series or file unit.
     *
     * @var string|null
     */
    protected $arrangement;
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
     * @var list<mixed>|null
     */
    protected $creators;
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
     * @var list<string>|null
     */
    protected $dispositionAuthorityNumbers;
    /**
     * The identification of the production or pre-production stage of audiovisual materials (motion pictures, sound recordings or video recordings).
     *
     * @var string|null
     */
    protected $editStatus;
    /**
     * The last number of the Congress during which the archival materials were created.
     *
     * @var int|null
     */
    protected $endCongress;
    /**
     * Total count of file units which are children of this object.
     *
     * @var int|null
     */
    protected $fileUnitCount;
    /**
     * @var list<object>|null
     */
    protected $findingAids;
    /**
     * A list of naId values representing archival control groups of which this series was a part.
     *
     * @var list<int>|null
     */
    protected $formerlyContainedBy;
    /**
     * Identifiable and otherwise relevant information about archival control groups that at one time were parents or more distant ancestors to this description.
     *
     * @var list<mixed>|null
     */
    protected $formerAncestors;
    /**
     * The description of why the archival materials were created. This element differs from scopeAndContentNote which describes the significant information contained within the records. This data element is about the activities that resulted in the creation of the archival materials. The scopeAndContentNote value is what is in the archival materials.
     *
     * @var string|null
     */
    protected $functionAndUse;
    /**
     * @var list<string>|null
     */
    protected $generalNotes;
    /**
     * @var list<string>|null
     */
    protected $generalRecordTypes;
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
     * @var list<string>|null
     */
    protected $internalTransferNumbers;
    /**
     * Number of items (including audiovisual items) within this series or file unit.
     *
     * @var int|null
     */
    protected $itemCount;
    /**
     * @var list<string>|null
     */
    protected $languages;
    /**
     * The archival control group level (record group or collection) or hierarchical description level (series, file unit, or item) of the archival materials.
     *
     * @var string|null
     */
    protected $levelOfDescription;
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
     * The explanation of an agency or NARA-assigned numbering scheme.
     *
     * @var string|null
     */
    protected $numberingNote;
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
    protected $pyhsicalOccurrences;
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
     * The identification of the sound characteristics (absence or presence of sound) of audiovisual materials.
     *
     * @var string|null
     */
    protected $soundType;
    /**
     * @var list<mixed>|null
     */
    protected $subjects;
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
     * @return list<string>|null
     */
    public function getAccessionNumbers(): ?array
    {
        return $this->accessionNumbers;
    }

    /**
     * @param list<string>|null $accessionNumbers
     */
    public function setAccessionNumbers(?array $accessionNumbers): self
    {
        $this->initialized['accessionNumbers'] = true;
        $this->accessionNumbers = $accessionNumbers;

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
     * Identifiable and otherwise relevant information about archival control groups that are parents or more distant ancestors to this series.
     *
     * @return list<mixed>|null
     */
    public function getAncestors(): ?array
    {
        return $this->ancestors;
    }

    /**
     * Identifiable and otherwise relevant information about archival control groups that are parents or more distant ancestors to this series.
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
     * The pattern or ordering sequence, such as alphabetical or chronological, of the archival material.  Helps users locate particular archival materials within a series or file unit.
     */
    public function getArrangement(): ?string
    {
        return $this->arrangement;
    }

    /**
     * The pattern or ordering sequence, such as alphabetical or chronological, of the archival material.  Helps users locate particular archival materials within a series or file unit.
     */
    public function setArrangement(?string $arrangement): self
    {
        $this->initialized['arrangement'] = true;
        $this->arrangement = $arrangement;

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
     * @return list<mixed>|null
     */
    public function getCreators(): ?array
    {
        return $this->creators;
    }

    /**
     * @param list<mixed>|null $creators
     */
    public function setCreators(?array $creators): self
    {
        $this->initialized['creators'] = true;
        $this->creators = $creators;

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
     * @return list<string>|null
     */
    public function getDispositionAuthorityNumbers(): ?array
    {
        return $this->dispositionAuthorityNumbers;
    }

    /**
     * @param list<string>|null $dispositionAuthorityNumbers
     */
    public function setDispositionAuthorityNumbers(?array $dispositionAuthorityNumbers): self
    {
        $this->initialized['dispositionAuthorityNumbers'] = true;
        $this->dispositionAuthorityNumbers = $dispositionAuthorityNumbers;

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
     * Total count of file units which are children of this object.
     */
    public function getFileUnitCount(): ?int
    {
        return $this->fileUnitCount;
    }

    /**
     * Total count of file units which are children of this object.
     */
    public function setFileUnitCount(?int $fileUnitCount): self
    {
        $this->initialized['fileUnitCount'] = true;
        $this->fileUnitCount = $fileUnitCount;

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
     * A list of naId values representing archival control groups of which this series was a part.
     *
     * @return list<int>|null
     */
    public function getFormerlyContainedBy(): ?array
    {
        return $this->formerlyContainedBy;
    }

    /**
     * A list of naId values representing archival control groups of which this series was a part.
     *
     * @param list<int>|null $formerlyContainedBy
     */
    public function setFormerlyContainedBy(?array $formerlyContainedBy): self
    {
        $this->initialized['formerlyContainedBy'] = true;
        $this->formerlyContainedBy = $formerlyContainedBy;

        return $this;
    }

    /**
     * Identifiable and otherwise relevant information about archival control groups that at one time were parents or more distant ancestors to this description.
     *
     * @return list<mixed>|null
     */
    public function getFormerAncestors(): ?array
    {
        return $this->formerAncestors;
    }

    /**
     * Identifiable and otherwise relevant information about archival control groups that at one time were parents or more distant ancestors to this description.
     *
     * @param list<mixed>|null $formerAncestors
     */
    public function setFormerAncestors(?array $formerAncestors): self
    {
        $this->initialized['formerAncestors'] = true;
        $this->formerAncestors = $formerAncestors;

        return $this;
    }

    /**
     * The description of why the archival materials were created. This element differs from scopeAndContentNote which describes the significant information contained within the records. This data element is about the activities that resulted in the creation of the archival materials. The scopeAndContentNote value is what is in the archival materials.
     */
    public function getFunctionAndUse(): ?string
    {
        return $this->functionAndUse;
    }

    /**
     * The description of why the archival materials were created. This element differs from scopeAndContentNote which describes the significant information contained within the records. This data element is about the activities that resulted in the creation of the archival materials. The scopeAndContentNote value is what is in the archival materials.
     */
    public function setFunctionAndUse(?string $functionAndUse): self
    {
        $this->initialized['functionAndUse'] = true;
        $this->functionAndUse = $functionAndUse;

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
    public function getGeneralRecordTypes(): ?array
    {
        return $this->generalRecordTypes;
    }

    /**
     * @param list<string>|null $generalRecordTypes
     */
    public function setGeneralRecordTypes(?array $generalRecordTypes): self
    {
        $this->initialized['generalRecordTypes'] = true;
        $this->generalRecordTypes = $generalRecordTypes;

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
     * Number of items (including audiovisual items) within this series or file unit.
     */
    public function getItemCount(): ?int
    {
        return $this->itemCount;
    }

    /**
     * Number of items (including audiovisual items) within this series or file unit.
     */
    public function setItemCount(?int $itemCount): self
    {
        $this->initialized['itemCount'] = true;
        $this->itemCount = $itemCount;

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
     * The explanation of an agency or NARA-assigned numbering scheme.
     */
    public function getNumberingNote(): ?string
    {
        return $this->numberingNote;
    }

    /**
     * The explanation of an agency or NARA-assigned numbering scheme.
     */
    public function setNumberingNote(?string $numberingNote): self
    {
        $this->initialized['numberingNote'] = true;
        $this->numberingNote = $numberingNote;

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
    public function getPyhsicalOccurrences(): ?array
    {
        return $this->pyhsicalOccurrences;
    }

    /**
     * @param list<object>|null $pyhsicalOccurrences
     */
    public function setPyhsicalOccurrences(?array $pyhsicalOccurrences): self
    {
        $this->initialized['pyhsicalOccurrences'] = true;
        $this->pyhsicalOccurrences = $pyhsicalOccurrences;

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
