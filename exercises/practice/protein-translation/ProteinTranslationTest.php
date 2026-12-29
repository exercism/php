<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class ProteinTranslationTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'ProteinTranslation.php';
    }

    /**
     * uuid: 2c44f7bf-ba20-43f7-a3bf-f2219c0c3f98
     */
    #[TestDox('Empty RNA sequence results in no proteins')]
    public function testEmptyRNASequenceResultsInNoProteins(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            [],
            $translator->getProteins('')
        );
    }

    /**
     * uuid: 96d3d44f-34a2-4db4-84cd-fff523e069be
     */
    #[TestDox('Methionine RNA sequence')]
    public function testMethionineRNASequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Methionine'],
            $translator->getProteins('AUG')
        );
    }

    /**
     * uuid: 1b4c56d8-d69f-44eb-be0e-7b17546143d9
     */
    #[TestDox('Phenylalanine RNA sequence 1')]
    public function testPhenylalanineRNASequence1(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Phenylalanine'],
            $translator->getProteins('UUU')
        );
    }

    /**
     * uuid: 81b53646-bd57-4732-b2cb-6b1880e36d11
     */
    #[TestDox('Phenylalanine RNA sequence 2')]
    public function testPhenylalanineRNASequence2(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Phenylalanine'],
            $translator->getProteins('UUC')
        );
    }

    /**
     * uuid: 42f69d4f-19d2-4d2c-a8b0-f0ae9ee1b6b4
     */
    #[TestDox('Leucine RNA sequence 1')]
    public function testLeucineRNASequence1(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Leucine'],
            $translator->getProteins('UUA')
        );
    }

    /**
     * uuid: ac5edadd-08ed-40a3-b2b9-d82bb50424c4
     */
    #[TestDox('Leucine RNA sequence 2')]
    public function testLeucineRNASequence2(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Leucine'],
            $translator->getProteins('UUG')
        );
    }

    /**
     * uuid: 8bc36e22-f984-44c3-9f6b-ee5d4e73f120
     */
    #[TestDox('Serine RNA sequence 1')]
    public function testSerineRNASequence1(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Serine'],
            $translator->getProteins('UCU')
        );
    }

    /**
     * uuid: 5c3fa5da-4268-44e5-9f4b-f016ccf90131
     */
    #[TestDox('Serine RNA sequence 2')]
    public function testSerineRNASequence2(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Serine'],
            $translator->getProteins('UCC')
        );
    }

    /**
     * uuid: 00579891-b594-42b4-96dc-7ff8bf519606
     */
    #[TestDox('Serine RNA sequence 3')]
    public function testSerineRNASequence3(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Serine'],
            $translator->getProteins('UCA')
        );
    }

    /**
     * uuid: 08c61c3b-fa34-4950-8c4a-133945570ef6
     */
    #[TestDox('Serine RNA sequence 4')]
    public function testSerineRNASequence4(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Serine'],
            $translator->getProteins('UCG')
        );
    }

    /**
     * uuid: 54e1e7d8-63c0-456d-91d2-062c72f8eef5
     */
    #[TestDox('Tyrosine RNA sequence 1')]
    public function testTyrosineRNASequence1(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Tyrosine'],
            $translator->getProteins('UAU')
        );
    }

    /**
     * uuid: 47bcfba2-9d72-46ad-bbce-22f7666b7eb1
     */
    #[TestDox('Tyrosine RNA sequence 2')]
    public function testTyrosineRNASequence2(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Tyrosine'],
            $translator->getProteins('UAC')
        );
    }

    /**
     * uuid: 3a691829-fe72-43a7-8c8e-1bd083163f72
     */
    #[TestDox('Cysteine RNA sequence 1')]
    public function testCysteineRNASequence1(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Cysteine'],
            $translator->getProteins('UGU')
        );
    }

    /**
     * uuid: 1b6f8a26-ca2f-43b8-8262-3ee446021767
     */
    #[TestDox('Cysteine RNA sequence 2')]
    public function testCysteineRNASequence2(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Cysteine'],
            $translator->getProteins('UGC')
        );
    }

    /**
     * uuid: 1e91c1eb-02c0-48a0-9e35-168ad0cb5f39
     */
    #[TestDox('Tryptophan RNA sequence')]
    public function testTryptophanRNASequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Tryptophan'],
            $translator->getProteins('UGG')
        );
    }

    /**
     * uuid: e547af0b-aeab-49c7-9f13-801773a73557
     */
    #[TestDox('STOP codon RNA sequence 1')]
    public function testSTOPCodonRNASequence1(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            [],
            $translator->getProteins('UAA')
        );
    }

    /**
     * uuid: 67640947-ff02-4f23-a2ef-816f8a2ba72e
     */
    #[TestDox('STOP codon RNA sequence 2')]
    public function testSTOPCodonRNASequence2(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            [],
            $translator->getProteins('UAG')
        );
    }

    /**
     * uuid: 9c2ad527-ebc9-4ace-808b-2b6447cb54cb
     */
    #[TestDox('STOP codon RNA sequence 3')]
    public function testSTOPCodonRNASequence3(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            [],
            $translator->getProteins('UGA')
        );
    }

    /**
     * uuid: f4d9d8ee-00a8-47bf-a1e3-1641d4428e54
     */
    #[TestDox('Sequence of two protein codons translates into proteins')]
    public function testSequenceOfTwoProteinCodonsTranslatesIntoProteins(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Phenylalanine', 'Phenylalanine'],
            $translator->getProteins('UUUUUU')
        );
    }

    /**
     * uuid: dd22eef3-b4f1-4ad6-bb0b-27093c090a9d
     */
    #[TestDox('Sequence of two different protein codons translates into proteins')]
    public function testSequenceOfTwoDifferentProteinCodonsTranslatesIntoProteins(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Leucine', 'Leucine'],
            $translator->getProteins('UUAUUG')
        );
    }

    /**
     * uuid: d0f295df-fb70-425c-946c-ec2ec185388e
     */
    #[TestDox('Translate RNA strand into correct protein list')]
    public function testTranslateRNAStrandIntoCorrectProteinList(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Methionine', 'Phenylalanine', 'Tryptophan'],
            $translator->getProteins('AUGUUUUGG')
        );
    }

    /**
     * uuid: e30e8505-97ec-4e5f-a73e-5726a1faa1f4
     */
    #[TestDox('Translation stops if STOP codon at beginning of sequence')]
    public function testTranslationStopsIfSTOPCodonAtBeginningOfSequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            [],
            $translator->getProteins('UAGUGG')
        );
    }

    /**
     * uuid: 5358a20b-6f4c-4893-bce4-f929001710f3
     */
    #[TestDox('Translation stops if STOP codon at end of two-codon sequence')]
    public function testTranslationStopsIfSTOPCodonAtEndOfTwoCodonSequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Tryptophan'],
            $translator->getProteins('UGGUAG')
        );
    }

    /**
     * uuid: ba16703a-1a55-482f-bb07-b21eef5093a3
     */
    #[TestDox('Translation stops if STOP codon at end of three-codon sequence')]
    public function testTranslationStopsIfSTOPCodonAtEndOfThreeCodonSequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Methionine', 'Phenylalanine'],
            $translator->getProteins('AUGUUUUAA')
        );
    }

    /**
     * uuid: 4089bb5a-d5b4-4e71-b79e-b8d1f14a2911
     */
    #[TestDox('Translation stops if STOP codon in middle of three-codon sequence')]
    public function testTranslationStopsIfSTOPCodonInMiddleOfThreeCodonSequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Tryptophan'],
            $translator->getProteins('UGGUAGUGG')
        );
    }

    /**
     * uuid: 2c2a2a60-401f-4a80-b977-e0715b23b93d
     */
    #[TestDox('Translation stops if STOP codon in middle of six-codon sequence')]
    public function testTranslationStopsIfSTOPCodonInMiddleOfSixCodonSequence(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Tryptophan', 'Cysteine', 'Tyrosine'],
            $translator->getProteins('UGGUGUUAUUAAUGGUUU')
        );
    }

    /**
     * uuid: f6f92714-769f-4187-9524-e353e8a41a80
     */
    #[TestDox('Sequence of two non-STOP codons does not translate to a STOP codon')]
    public function testSequenceOfTwoNonSTOPCodonsDoesNotTranslateToASTOPCodon(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Methionine', 'Methionine'],
            $translator->getProteins('AUGAUG')
        );
    }

    /**
     * uuid: 9eac93f3-627a-4c90-8653-6d0a0595bc6f
     */
    #[TestDox("Unknown nucleotides, not part of a codon, can't translate")]
    public function testUnknownNucleotidesNotPartOfACodonCanTTranslate(): void
    {
        $translator = new ProteinTranslation();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid codon');

        $translator->getProteins('XYZ');
    }

    /**
     * uuid: 9d73899f-e68e-4291-b1e2-7bf87c00f024
     */
    #[TestDox("Incomplete RNA sequence can't translate")]
    public function testIncompleteRNASequenceCanTTranslate(): void
    {
        $translator = new ProteinTranslation();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid codon');

        $translator->getProteins('AUGU');
    }

    /**
     * uuid: 43945cf7-9968-402d-ab9f-b8a28750b050
     */
    #[TestDox('Incomplete RNA sequence can translate if valid until a STOP codon')]
    public function testIncompleteRNASequenceCanTranslateIfValidUntilASTOPCodon(): void
    {
        $translator = new ProteinTranslation();
        $this->assertEquals(
            ['Phenylalanine', 'Phenylalanine'],
            $translator->getProteins('UUCUUCUAAUGGU')
        );
    }
}
