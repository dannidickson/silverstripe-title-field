<?php

namespace dannidickson\TitleField\Tests\Forms;

use SilverStripe\Dev\SapphireTest;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\TextField;
use dannidickson\TitleField\Forms\TitleField;

class TitleFieldTest extends SapphireTest
{
    /**
     * @var TitleField
     */
    protected $field;

    protected function setUp(): void
    {
        parent::setUp();

        $this->field = new TitleField('Title', 'Page Title');
    }

    public function testFieldIsAssignedTitleInConstructor()
    {
        $this->assertSame('Page Title', $this->field->Title());
    }

    public function testFieldUsesDefaultTitleWhenNoneProvided()
    {
        $field = new TitleField('Title');
        $this->assertSame('Title', $field->Title());
    }

    public function testFieldContainsTwoChildren()
    {
        $children = $this->field->getChildren();
        $this->assertCount(2, $children);
        $this->assertInstanceOf(TextField::class, $children->first());
        $this->assertInstanceOf(DropdownField::class, $children->last());
    }

    public function testTextFieldHasCorrectName()
    {
        $textField = $this->field->getChildren()->first();
        $this->assertSame('Title', $textField->getName());
    }

    public function testDropdownFieldHasCorrectName()
    {
        $dropdown = $this->field->getChildren()->last();
        $this->assertSame('TitleLevel', $dropdown->getName());
    }

    public function testDropdownHasAllDefaultOptions()
    {
        $dropdown = $this->field->getChildren()->last();
        $options = $dropdown->getSource();

        $expectedKeys = [
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'hidden'
        ];

        foreach ($expectedKeys as $key) {
            $this->assertArrayHasKey($key, $options);
        }

        $this->assertCount(8, $options);
    }

    public function testDisallowedLevelsRemovesOptions()
    {
        $this->field->disallowedLevels(['h1', 'hidden']);

        $dropdown = $this->field->getChildren()->last();
        $options = $dropdown->getSource();

        $expectedToDisallowed = ['h1', 'hidden'];
        foreach ($expectedToDisallowed as $key) {
            $this->assertArrayNotHasKey($key, $options);
        }

        $expectedToRemain = ['h2', 'h3', 'h4', 'h5', 'h6', 'p'];
        foreach ($expectedToRemain as $key) {
            $this->assertArrayHasKey($key, $options);
        }

        $this->assertCount(6, $options);
    }

    public function testDisallowedLevelsCanBeChained()
    {
        $field = (new TitleField('Title', 'Test'))
            ->disallowedLevels(['h1', 'p'])
            ->setDescription('Test description');

        $dropdown = $field->getChildren()->last();
        $options = $dropdown->getSource();

        $this->assertArrayNotHasKey('h1', $options);
        $this->assertArrayNotHasKey('p', $options);
        $this->assertSame('Test description', $field->getDescription());
    }

    public function testDisallowedLevelsWithEmptyArray()
    {
        $this->field->disallowedLevels([]);

        $dropdown = $this->field->getChildren()->last();
        $options = $dropdown->getSource();

        $this->assertCount(8, $options, 'Empty disallowed array should show all options');
    }

    public function testDisallowedLevelsWithAllOptions()
    {
        $this->field->disallowedLevels(['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'hidden']);

        $dropdown = $this->field->fieldByName('TitleLevel');

        $this->assertNull($dropdown, 'Dropdown should be removed when all options are disallowed');
        $this->assertCount(1, $this->field->getChildren(), 'Should only have TextField remaining');
    }

    public function testGetInputIDReturnsTextFieldID()
    {
        $textField = $this->field->getChildren()->first();
        $expectedID = $textField->ID();

        $this->assertSame($expectedID, $this->field->getInputID());
    }

    public function testGetForAttributeReturnsTextFieldID()
    {
        $textField = $this->field->getChildren()->first();
        $expectedID = $textField->ID();

        $this->assertSame($expectedID, $this->field->getForAttribute());
    }

    public function testGetMessageDelegatesToChildTextField()
    {
        $children = $this->field->getChildren();
        $textField = $children->first();
        $textField->setMessage('Test error message', 'error');

        $this->assertSame('Test error message', $this->field->getMessage());
        $this->assertSame('error', $this->field->getMessageType());
    }

    public function testGetMessageDelegatesToChildDropdown()
    {
        $children = $this->field->getChildren();
        $dropdown = $children->last();
        $dropdown->setMessage('Dropdown error', 'warning');

        $this->assertSame('Dropdown error', $this->field->getMessage());
        $this->assertSame('warning', $this->field->getMessageType());
    }

    public function testGetMessageReturnsEmptyWhenNoMessages()
    {
        $this->assertSame('', $this->field->getMessage());
        $this->assertSame('', $this->field->getMessageType());
    }

    public function testGetMessageCastDelegatesToChildren()
    {
        $children = $this->field->getChildren();
        $textField = $children->first();
        $textField->setMessage('Test message', 'error');

        $messageCast = $this->field->getMessageCast();
        $this->assertNotEmpty($messageCast);
    }


}
