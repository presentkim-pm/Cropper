<?php

/**
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author       PresentKim (debe3721@gmail.com)
 * @link         https://github.com/PresentKim
 * @license      https://www.gnu.org/licenses/lgpl-3.0 LGPL-3.0 License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace kim\present\cropper;

use kim\present\removeplugindatafolder\PluginDataFolderEraser;
use pocketmine\block\Block;
use pocketmine\block\CocoaBlock;
use pocketmine\block\Crops;
use pocketmine\block\NetherWartPlant;
use pocketmine\block\Stem;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\plugin\PluginBase;
use pocketmine\scheduler\ClosureTask;
use pocketmine\world\particle\HappyVillagerParticle;
use pocketmine\world\World;

final class Main extends PluginBase implements Listener{

    public const PERMISSION_USE = "cropper.use";

    /** Number of green particles shown when a crop is replanted */
    private const REPLANT_PARTICLE_COUNT = 5;

    protected function onEnable() : void{
        PluginDataFolderEraser::erase($this);
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    /** @priority HIGH */
    public function onBlockBreakEvent(BlockBreakEvent $event) : void{
        $block = $event->getBlock();
        if(!self::isRipeCrop($block)){
            return;
        }

        $player = $event->getPlayer();
        if(!$player->isSurvival() || !$player->hasPermission(self::PERMISSION_USE)){
            return;
        }

        $seedItem = $block->getPickedItem();
        $drops = $event->getDrops();
        $found = false;
        for($i = 0, $size = count($drops); $i < $size; ++$i){
            if($drops[$i]->equals($seedItem)){
                $drops[$i]->setCount($drops[$i]->getCount() - 1);
                if($drops[$i]->getCount() <= 0){
                    unset($drops[$i]);
                }
                $found = true;
                break;
            }
        }
        if($found){
            $event->setDrops(array_values($drops));
        }elseif(count($player->getInventory()->removeItem($seedItem)) > 0){
            return;
        }

        // Cocoa is attached to the side of a jungle log, the others are planted on the block below
        $face = $block instanceof CocoaBlock ? $block->getFacing() : Facing::UP;

        //Run useItemOn() when after BlockBreakEvent processing.
        $this->getScheduler()->scheduleDelayedTask(new ClosureTask(function() use ($player, $block, $seedItem, $face) : void{
            $world = $player->getWorld();
            $pos = $block->getPosition();
            // The break effects were already played by useBreakOn(), so only the planting effects are added here
            if(
                !$player->isConnected()
                || !$player->isAlive()
                || !$world->useItemOn($pos->getSide(Facing::opposite($face)), $seedItem, $face, new Vector3(0, 0, 0), $player, true)
            ){
                $world->dropItem($pos, $seedItem);
                return;
            }

            self::addReplantParticles($world, $pos->add(0.5, 0.3, 0.5));
        }), 1);
    }

    /**
     * @handleCancelled
     * @priority MONITOR
     */
    public function onPlayerInteractEvent(PlayerInteractEvent $event) : void{
        if($event->getAction() !== PlayerInteractEvent::RIGHT_CLICK_BLOCK){
            return;
        }

        $block = $event->getBlock();
        if(!self::isRipeCrop($block)){
            return;
        }

        $player = $event->getPlayer();
        if(!$player->isSurvival() || $player->isSneaking() || !$player->hasPermission(self::PERMISSION_USE)){
            return;
        }

        // Break with a copy of the held item, so its enchantments (e.g. fortune) apply to the drops
        // without wearing out the tool.
        $item = clone $player->getInventory()->getItemInHand();
        if($player->getWorld()->useBreakOn($block->getPosition(), $item, $player, true)){
            $player->getHungerManager()->exhaust(0.005, PlayerExhaustEvent::CAUSE_MINING);
        }
    }

    /** Adds a small burst of green particles around the given position */
    private static function addReplantParticles(World $world, Vector3 $center) : void{
        for($i = 0; $i < self::REPLANT_PARTICLE_COUNT; ++$i){
            $offset = new Vector3(
                (mt_rand(-100, 100) / 100) * 0.35,
                (mt_rand(0, 100) / 100) * 0.4,
                (mt_rand(-100, 100) / 100) * 0.35
            );
            $world->addParticle($center->addVector($offset), new HappyVillagerParticle());
        }
    }

    public static function isRipeCrop(Block $block) : bool{
        return match(true){
            $block instanceof Stem => false,
            $block instanceof Crops => $block->getAge() >= Crops::MAX_AGE,
            $block instanceof NetherWartPlant => $block->getAge() >= NetherWartPlant::MAX_AGE,
            $block instanceof CocoaBlock => $block->getAge() >= CocoaBlock::MAX_AGE,
            default => false
        };
    }
}
