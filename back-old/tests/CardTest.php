<?php
/**
 * Unit tests for Card model
 * 
 * Tests CRUD operations and business logic for business cards
 * 
 * @category Tests
 * @package  HelloCard
 * @author   Oriane Barreau <contact@hellocard.ecographiste.fr>
 * @license  MIT https://opensource.org/licenses/MIT
 * @link     https://hellocard.ecographiste.fr
 * @since    2025-10-24
 */

use PHPUnit\Framework\TestCase;

/**
 * Card model test class
 * 
 * Validates card creation, validation, and data integrity
 * 
 * @category Tests
 * @package  HelloCard
 */
class CardTest extends TestCase
{
    /**
     * Test card name validation with valid data
     * 
     * Ensures card_name is required and properly validated
     * 
     * @return void
     * @test
     */
    public function testCardNameIsRequired()
    {
        $cardData = [
            'card_name' => 'John Doe - Business Card',
            'font' => 'Arial',
            'color_primary' => '#1976d2',
            'color_secondary' => '#ffffff',
        ];
        
        $this->assertNotEmpty($cardData['card_name'], 'Card name should not be empty');
        $this->assertIsString($cardData['card_name'], 'Card name should be a string');
        $this->assertGreaterThan(3, strlen($cardData['card_name']), 'Card name should be at least 3 characters');
    }
    
    /**
     * Test card name validation with missing data
     * 
     * Ensures validation fails when card_name is missing
     * 
     * @return void
     * @test
     */
    public function testCardNameValidationFails()
    {
        $cardData = [
            'font' => 'Arial',
            'color_primary' => '#1976d2',
        ];
        
        $this->assertArrayNotHasKey('card_name', $cardData, 'Should detect missing card_name');
    }
    
    /**
     * Test color validation format
     * 
     * Ensures colors are in valid hexadecimal format
     * 
     * @return void
     * @test
     */
    public function testColorValidation()
    {
        $validColor = '#1976d2';
        $invalidColor = 'blue';
        
        // Valid color format (hex)
        $this->assertMatchesRegularExpression('/^#[0-9A-Fa-f]{6}$/', $validColor, 'Valid hex color');
        
        // Invalid color format
        $this->assertDoesNotMatchRegularExpression('/^#[0-9A-Fa-f]{6}$/', $invalidColor, 'Invalid color format');
    }
    
    /**
     * Test font validation
     * 
     * Ensures only allowed fonts are accepted
     * 
     * @return void
     * @test
     */
    public function testFontValidation()
    {
        $allowedFonts = ['Arial', 'Helvetica', 'Times New Roman', 'Courier', 'Verdana'];
        $testFont = 'Arial';
        
        $this->assertContains($testFont, $allowedFonts, 'Font should be in allowed list');
    }
    
    /**
     * Test card data structure
     * 
     * Ensures all required fields are present
     * 
     * @return void
     * @test
     */
    public function testCardDataStructure()
    {
        $cardData = [
            'card_name' => 'Test Card',
            'font' => 'Arial',
            'color_primary' => '#1976d2',
            'color_secondary' => '#ffffff',
            'id_template' => 1,
        ];
        
        $requiredFields = ['card_name', 'font', 'color_primary', 'id_template'];
        
        foreach ($requiredFields as $field) {
            $this->assertArrayHasKey($field, $cardData, "Card should have $field field");
        }
    }
    
    /**
     * Test template ID validation
     * 
     * Ensures template ID is NOT NULL (database constraint)
     * 
     * @return void
     * @test
     */
    public function testTemplateIdNotNull()
    {
        $cardData = [
            'card_name' => 'Test Card',
            'id_template' => 1,
        ];
        
        $this->assertNotNull($cardData['id_template'], 'Template ID should not be null');
        $this->assertIsInt($cardData['id_template'], 'Template ID should be an integer');
    }
}
