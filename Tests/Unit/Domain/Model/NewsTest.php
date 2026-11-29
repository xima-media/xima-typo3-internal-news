<?php

declare(strict_types=1);

/*
 * This file is part of the "xima_typo3_internal_news" TYPO3 CMS extension.
 *
 * (c) 2025-2026 Konrad Michalik <hej@konradmichalik.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Xima\XimaTypo3InternalNews\Tests\Unit\Domain\Model;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use Xima\XimaTypo3InternalNews\Domain\Model\{Date, News};

/**
 * NewsTest.
 *
 * @author Konrad Michalik <hej@konradmichalik.dev>
 * @license GPL-2.0-or-later
 */
final class NewsTest extends TestCase
{
    private News $subject;

    protected function setUp(): void
    {
        $this->subject = new News();
    }

    #[Test]
    public function titleCanBeSet(): void
    {
        $title = 'Test News Title';
        $this->subject->setTitle($title);

        self::assertSame($title, $this->subject->getTitle());
    }

    #[Test]
    public function titleIsEmptyByDefault(): void
    {
        self::assertSame('', $this->subject->getTitle());
    }

    #[Test]
    public function descriptionCanBeSet(): void
    {
        $description = 'Test news description';
        $this->subject->setDescription($description);

        self::assertSame($description, $this->subject->getDescription());
    }

    #[Test]
    public function descriptionIsEmptyByDefault(): void
    {
        self::assertSame('', $this->subject->getDescription());
    }

    #[Test]
    public function mediaCanBeSet(): void
    {
        $media = $this->createMock(FileReference::class);
        $this->subject->setMedia($media);

        self::assertSame($media, $this->subject->getMedia());
    }

    #[Test]
    public function mediaIsNullByDefault(): void
    {
        self::assertNull($this->subject->getMedia());
    }

    #[Test]
    public function topCanBeSet(): void
    {
        $this->subject->setTop(true);
        self::assertTrue($this->subject->isTop());

        $this->subject->setTop(false);
        self::assertFalse($this->subject->isTop());
    }

    #[Test]
    public function topIsFalseByDefault(): void
    {
        self::assertFalse($this->subject->isTop());
    }

    #[Test]
    public function datesCanBeSet(): void
    {
        $dates = new ObjectStorage();
        $date = new Date();
        $dates->attach($date);

        $this->subject->setDates($dates);

        self::assertSame($dates, $this->subject->getDates());
        self::assertTrue($this->subject->getDates()->contains($date));
    }

    #[Test]
    public function datesIsEmptyObjectStorageByDefault(): void
    {
        $dates = $this->subject->getDates();

        self::assertSame(0, $dates->count());
    }

    #[Test]
    public function categoriesCanBeSet(): void
    {
        $categories = new ObjectStorage();
        $this->subject->setCategories($categories);

        self::assertSame($categories, $this->subject->getCategories());
    }

    #[Test]
    public function categoriesIsEmptyObjectStorageByDefault(): void
    {
        $categories = $this->subject->getCategories();

        self::assertSame(0, $categories->count());
    }

    #[Test]
    public function tstampCanBeRetrieved(): void
    {
        // Note: tstamp is protected and has no setter, so we can only test the getter
        // In real usage, this would be set by TYPO3's persistence layer
        self::assertNull($this->subject->getTstamp());
    }
}
