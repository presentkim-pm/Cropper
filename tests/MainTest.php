<?php

declare(strict_types=1);

namespace kim\present\cropper\tests;

use kim\present\cropper\Main;
use pocketmine\block\Block;
use pocketmine\block\CocoaBlock;
use pocketmine\block\Crops;
use pocketmine\block\NetherWartPlant;
use pocketmine\block\VanillaBlocks;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MainTest extends TestCase{

    /** @return iterable<string, array{Block, bool}> */
    public static function blockProvider() : iterable{
        foreach([
            'wheat' => VanillaBlocks::WHEAT(),
            'carrot' => VanillaBlocks::CARROTS(),
            'potato' => VanillaBlocks::POTATOES(),
            'beetroot' => VanillaBlocks::BEETROOTS(),
        ] as $name => $crop){
            yield "$name ripe" => [(clone $crop)->setAge(Crops::MAX_AGE), true];
            yield "$name sprout" => [(clone $crop)->setAge(0), false];
            yield "$name almost" => [(clone $crop)->setAge(Crops::MAX_AGE - 1), false];
        }
        yield 'nether wart ripe' => [VanillaBlocks::NETHER_WART()->setAge(NetherWartPlant::MAX_AGE), true];
        yield 'nether wart almost' => [VanillaBlocks::NETHER_WART()->setAge(NetherWartPlant::MAX_AGE - 1), false];
        yield 'cocoa ripe' => [VanillaBlocks::COCOA_POD()->setAge(CocoaBlock::MAX_AGE), true];
        yield 'cocoa almost' => [VanillaBlocks::COCOA_POD()->setAge(CocoaBlock::MAX_AGE - 1), false];
        yield 'ripe pumpkin stem is not harvested' => [VanillaBlocks::PUMPKIN_STEM()->setAge(Crops::MAX_AGE), false];
        yield 'ripe melon stem is not harvested' => [VanillaBlocks::MELON_STEM()->setAge(Crops::MAX_AGE), false];
        yield 'stone' => [VanillaBlocks::STONE(), false];
        yield 'air' => [VanillaBlocks::AIR(), false];
    }

    #[DataProvider('blockProvider')]
    public function testIsRipeCrop(Block $block, bool $expected) : void{
        self::assertSame($expected, Main::isRipeCrop($block));
    }
}
