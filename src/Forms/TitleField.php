<?php

namespace dannidickson\TitleField\Forms;

use SilverStripe\Forms\CompositeField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\TextField;
use SilverStripe\View\Requirements;

class TitleField extends CompositeField
{
    protected $schemaComponent = 'TitleField';

    protected array $disallowedLevels = [];

    /**
     * Set the composite's title to that of the first child
     *
     * @param string|null $title
     */
    public function __construct($name, $title = null)
    {
        if (!$title) {
            $title = _t(__CLASS__ . '.Title', 'Title');
        }

        $titleField = TextField::create('Title', $title);

        $fields = [$titleField];

        // Only add the dropdown if there are options available
        $options = $this->getTitleLevelOptions();
        if (!empty($options)) {
            $fields[] = DropdownField::create(
                'TitleLevel',
                _t(__CLASS__ . '.TitleLevelLabel', 'Display as'),
                $options
            );
        }

        parent::__construct($fields);

        $this->setName('Title');
        $this->setTitle($title);
        $this->setFieldHolderTemplate(self::class . '_holder');

        // Load the CSS for this field
        Requirements::css('dannidickson/silverstripe-title-field:client/dist/styles/bundle.css');
    }

    /**
     * Override to ensure the label points to the Title input field
     *
     * @param array|null $attrs
     * @return string
     */
    public function getAttributesHTML($attrs = null): string
    {
        // Get the Title field's ID
        $titleField = $this->fieldByName('Title');
        if ($titleField) {
            $this->setAttribute('data-input-id', $titleField->ID());
        }

        return parent::getAttributesHTML($attrs);
    }

    /**
     * Get the ID that the label should point to
     *
     * @return string|null
     */
    public function getForAttribute(): string|null
    {
        $titleField = $this->fieldByName('Title');
        return $titleField ? $titleField->ID() : null;
    }

    /**
     * Get the input field ID for the label
     *
     * @return string
     */
    public function getInputID(): string
    {
        $titleField = $this->fieldByName('Title');
        return $titleField ? $titleField->ID() : $this->ID();
    }

    /**
     * Set which heading levels should be hidden from the dropdown
     *
     * @param array $levels Array of level keys to disallow (e.g., ['h1', 'hidden'])
     * @return self
     */
    public function disallowedLevels(array $levels): self
    {
        $this->disallowedLevels = $levels;

        $options = $this->getTitleLevelOptions();
        $titleLevelField = $this->fieldByName('TitleLevel');

        // If all options are disallowed, remove the dropdown entirely
        if (empty($options)) {
            if ($titleLevelField) {
                $this->removeByName('TitleLevel');
            }
        } else {
            // Update the TitleLevel dropdown field with filtered options
            if ($titleLevelField) {
                $titleLevelField->setSource($options);
            }
        }

        return $this;
    }

    /**
     * Get the dropdown options for title heading levels
     *
     * @return array
     */
    protected function getTitleLevelOptions(): array
    {
        $allOptions = [
            'h1' => _t(__CLASS__ . '.Heading1', 'Heading 1'),
            'h2' => _t(__CLASS__ . '.Heading2', 'Heading 2'),
            'h3' => _t(__CLASS__ . '.Heading3', 'Heading 3'),
            'h4' => _t(__CLASS__ . '.Heading4', 'Heading 4'),
            'h5' => _t(__CLASS__ . '.Heading5', 'Heading 5'),
            'h6' => _t(__CLASS__ . '.Heading6', 'Heading 6'),
            'p' => _t(__CLASS__ . '.Paragraph', 'Paragraph'),
            'hidden' => _t(__CLASS__ . '.Hidden', 'Not shown'),
        ];

        // Filter out disallowed levels
        if (!empty($this->disallowedLevels)) {
            $allOptions = array_diff_key($allOptions, array_flip($this->disallowedLevels));
        }

        return $allOptions;
    }

    public function getMessage()
    {
        $message = parent::getMessage();
        if ($message) {
            return $message;
        }
        foreach ($this->getChildren() as $field) {
            $message = $field->getMessage();
            if ($message) {
                return $message;
            }
        }
        return '';
    }

    public function getMessageType()
    {
        $message = parent::getMessage();
        if ($message) {
            return parent::getMessageType();
        }
        foreach ($this->getChildren() as $field) {
            if ($field->getMessage()) {
                return $field->getMessageType();
            }
        }
        return '';
    }

    public function getMessageCast()
    {
        if ($this->message) {
            return parent::getMessageCast();
        }
        foreach ($this->getChildren() as $field) {
            if ($field->getMessage()) {
                return $field->getMessageCast();
            }
        }
        return '';
    }
}
