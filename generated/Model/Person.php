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

class Person extends \ArrayObject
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
     * Explanations or significant information relevant to the understanding of a person's life or activities.
     *
     * @var string|null
     */
    protected $biographicalNote;
    /**
     * The date on which the person was born.
     *
     * @var object|null
     */
    protected $birthDate;
    /**
     * The date on which the person died.
     *
     * @var object|null
     */
    protected $deathDate;
    /**
     * A more complete form of a person's name than is indicated in the name field.
     *
     * @var string|null
     */
    protected $fullerFormOfName;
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
     * Tracks the number and manner of the relationships to a person authority record.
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
     * The authorized name of person.
     *
     * @var string|null
     */
    protected $name;
    /**
     * A roman numeral which is the subsequent part of a person's forename (first name). In general, a numerator is usually only part of the names of popes and royalty.
     *
     * @var string|null
     */
    protected $numerator;
    /**
     * Heading and identifier of a primary authority record.  Represents a relationship between authorities or between authorities and descriptions.
     *
     * @var object|null
     */
    protected $organizationalReferences;
    /**
     * Titles and other words associated with a person's name, including titles designating rank, office, or nobility; terms of address (Mr., Mrs.); initials for an academic degree (MBA, Dr), a roman numeral used with a surname; or other phrases associated with a name (Saint, Statesman).
     *
     * @var string|null
     */
    protected $personalTitle;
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
     * Identifies roles that this person or organization fills.
     *
     * @var object|null
     */
    protected $role;
    /**
     * @var list<string>|null
     */
    protected $sourceNotes;
    /**
     * @var list<object>|null
     */
    protected $variantPersonNames;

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
     * Explanations or significant information relevant to the understanding of a person's life or activities.
     */
    public function getBiographicalNote(): ?string
    {
        return $this->biographicalNote;
    }

    /**
     * Explanations or significant information relevant to the understanding of a person's life or activities.
     */
    public function setBiographicalNote(?string $biographicalNote): self
    {
        $this->initialized['biographicalNote'] = true;
        $this->biographicalNote = $biographicalNote;

        return $this;
    }

    /**
     * The date on which the person was born.
     *
     * @return object|null
     */
    public function getBirthDate()
    {
        return $this->birthDate;
    }

    /**
     * The date on which the person was born.
     *
     * @param object|null $birthDate
     */
    public function setBirthDate($birthDate): self
    {
        $this->initialized['birthDate'] = true;
        $this->birthDate = $birthDate;

        return $this;
    }

    /**
     * The date on which the person died.
     *
     * @return object|null
     */
    public function getDeathDate()
    {
        return $this->deathDate;
    }

    /**
     * The date on which the person died.
     *
     * @param object|null $deathDate
     */
    public function setDeathDate($deathDate): self
    {
        $this->initialized['deathDate'] = true;
        $this->deathDate = $deathDate;

        return $this;
    }

    /**
     * A more complete form of a person's name than is indicated in the name field.
     */
    public function getFullerFormOfName(): ?string
    {
        return $this->fullerFormOfName;
    }

    /**
     * A more complete form of a person's name than is indicated in the name field.
     */
    public function setFullerFormOfName(?string $fullerFormOfName): self
    {
        $this->initialized['fullerFormOfName'] = true;
        $this->fullerFormOfName = $fullerFormOfName;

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
     * Tracks the number and manner of the relationships to a person authority record.
     *
     * @return object|null
     */
    public function getLinkCounts()
    {
        return $this->linkCounts;
    }

    /**
     * Tracks the number and manner of the relationships to a person authority record.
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
     * The authorized name of person.
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * The authorized name of person.
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;

        return $this;
    }

    /**
     * A roman numeral which is the subsequent part of a person's forename (first name). In general, a numerator is usually only part of the names of popes and royalty.
     */
    public function getNumerator(): ?string
    {
        return $this->numerator;
    }

    /**
     * A roman numeral which is the subsequent part of a person's forename (first name). In general, a numerator is usually only part of the names of popes and royalty.
     */
    public function setNumerator(?string $numerator): self
    {
        $this->initialized['numerator'] = true;
        $this->numerator = $numerator;

        return $this;
    }

    /**
     * Heading and identifier of a primary authority record.  Represents a relationship between authorities or between authorities and descriptions.
     *
     * @return object|null
     */
    public function getOrganizationalReferences()
    {
        return $this->organizationalReferences;
    }

    /**
     * Heading and identifier of a primary authority record.  Represents a relationship between authorities or between authorities and descriptions.
     *
     * @param object|null $organizationalReferences
     */
    public function setOrganizationalReferences($organizationalReferences): self
    {
        $this->initialized['organizationalReferences'] = true;
        $this->organizationalReferences = $organizationalReferences;

        return $this;
    }

    /**
     * Titles and other words associated with a person's name, including titles designating rank, office, or nobility; terms of address (Mr., Mrs.); initials for an academic degree (MBA, Dr), a roman numeral used with a surname; or other phrases associated with a name (Saint, Statesman).
     */
    public function getPersonalTitle(): ?string
    {
        return $this->personalTitle;
    }

    /**
     * Titles and other words associated with a person's name, including titles designating rank, office, or nobility; terms of address (Mr., Mrs.); initials for an academic degree (MBA, Dr), a roman numeral used with a surname; or other phrases associated with a name (Saint, Statesman).
     */
    public function setPersonalTitle(?string $personalTitle): self
    {
        $this->initialized['personalTitle'] = true;
        $this->personalTitle = $personalTitle;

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
     * Identifies roles that this person or organization fills.
     *
     * @return object|null
     */
    public function getRole()
    {
        return $this->role;
    }

    /**
     * Identifies roles that this person or organization fills.
     *
     * @param object|null $role
     */
    public function setRole($role): self
    {
        $this->initialized['role'] = true;
        $this->role = $role;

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
     * @return list<object>|null
     */
    public function getVariantPersonNames(): ?array
    {
        return $this->variantPersonNames;
    }

    /**
     * @param list<object>|null $variantPersonNames
     */
    public function setVariantPersonNames(?array $variantPersonNames): self
    {
        $this->initialized['variantPersonNames'] = true;
        $this->variantPersonNames = $variantPersonNames;

        return $this;
    }
}
