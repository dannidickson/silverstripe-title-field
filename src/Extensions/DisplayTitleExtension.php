<?php

namespace dannidickson\TitleField\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\ORM\FieldType\DBHTMLText;

/**
 * Extension that adds TitleField functionality to DataObjects

 */
class DisplayTitleExtension extends Extension
{
    /**
     * Database fields added by this extension
     *
     * @var array
     */
    private static $db = [
        'TitleLevel' => 'Varchar(16)',
    ];

    /**
     * Default values for new records
     *
     * @var array
     */
    private static $defaults = [
        'TitleLevel' => 'h2',
    ];

    /**
     * By default we never want to display the TitleLevel field
     * It show only be shown by the TitleField
     * or developer customizing it
     */
    public function updateCMSFields(&$fields)
    {
        $fields->removeByName([
            'TitleLevel',
        ]);
    }

    /**
     * Get the display title rendered as HTML
     *
     * @return DBHTMLText|null Returns the rendered title or null if hidden/empty
     */
    public function getDisplayTitle()
    {
        $owner = $this->getOwner();

        // Check if the owner has the required fields
        if (!isset($owner->Title) || !isset($owner->TitleLevel)) {
            return null;
        }

        return $this->renderTitle($owner->Title, $owner->TitleLevel);
    }

    protected function renderTitle($title, $level = 'h2'): DBHTMLText|null
    {
        if (empty($title) || $level === 'hidden') {
            return null;
        }

        $allowedLevels = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p'];
        if (!in_array($level, $allowedLevels)) {
            $level = 'h2';
        }

        return DBHTMLText::create()->setValue(sprintf('<%1$s>%2$s</%1$s>', $level, htmlspecialchars($title, ENT_QUOTES)));
    }

    /**
     * Get a readable version of the TitleLevel
     *
     * @return string
     */
    public function getTitleLevelNice()
    {
        $owner = $this->getOwner();

        if (!isset($owner->TitleLevel)) {
            return '';
        }

        $options = [
            'h1' => 'Heading 1',
            'h2' => 'Heading 2',
            'h3' => 'Heading 3',
            'h4' => 'Heading 4',
            'h5' => 'Heading 5',
            'h6' => 'Heading 6',
            'p' => 'Paragraph',
            'hidden' => 'Hidden',
        ];

        return isset($options[$owner->TitleLevel]) ? $options[$owner->TitleLevel] : $owner->TitleLevel;
    }
}
