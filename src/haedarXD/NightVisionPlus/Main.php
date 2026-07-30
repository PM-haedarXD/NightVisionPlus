<?php

declare(strict_types=1);

namespace haedarXD\NightVisionPlus;

use pocketmine\plugin\PluginBase;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\utils\TextFormat;

class Main extends PluginBase {

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool {
        if ($command->getName() === "nightvision") {
            if (!$sender instanceof Player) {
                $sender->sendMessage(TextFormat::RED . "This command can only be used in-game!");
                return true;
            }

            if (!isset($args[0])) {
                $sender->sendMessage(TextFormat::YELLOW . "Usage: /nightvision <on|off>");
                return true;
            }

            switch (strtolower($args[0])) {
                case "on":
                    $effect = new EffectInstance(VanillaEffects::NIGHT_VISION(), 999999, 0, false);
                    $sender->getEffects()->add($effect);
                    $sender->sendMessage(TextFormat::GREEN . "§lNight Vision enabled!");
                    break;

                case "off":
                    $sender->getEffects()->remove(VanillaEffects::NIGHT_VISION());
                    $sender->sendMessage(TextFormat::RED . "Night Vision disabled!");
                    break;

                default:
                    $sender->sendMessage(TextFormat::YELLOW . "Usage: /nightvision <on|off>");
                    break;
            }
            return true;
        }
        return false;
    }
}
