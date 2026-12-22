<?php

namespace ResooTR43;

use pocketmine\event\Listener;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\block\{BlockBreakEvent, BlockPlaceEvent};
use pocketmine\command\{Command, CommandSender};
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\item\{ItemFactory, Item};
use pocketmine\nbt\tag\ListTag;
use pocketmine\math\Vector3;
use form\{FormAPI, Form, CustomForm, ModalForm, SimpleForm};
use onebone\economyapi\EconomyAPI;

class ManuelSP extends PluginBase implements Listener{

    public function onEnable(): void {
        $this->cfgp = new Config($this->getDataFolder()."configp.yml");
        $this->cfgsp = new Config($this->getDataFolder()."configsp.yml");
        $this->getLogger()->info("§aEkleni Aktif");
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    public function onJoin(PlayerJoinEvent $event){
        $g = $event->getPlayer();
        $cfgp = new Config($this->getDataFolder()."configp.yml");
        $cfgp->set($g->getName(), "aktif");
        $cfgp->save();
    }

    public function onCommand(CommandSender $g, Command $cmd, string $label, array $args): bool {
        $cfgp = new Config($this->getDataFolder()."configp.yml");
        if ($cmd->getName() == "manuelsp"){
            if (!empty($args[0])){
                if (!empty($args[3])){
                    if ($args[0] == "spver"){
                        if (Server::getInstance()->isOp($g->getName())){
                            $this->GiveSP($args[1], $args[2], $args[3]);
                        }else{
                            $g->sendMessage("Bunun için yetkiniz yok");
                        }
                    }
                }
                if ($args[0] == "aktif" or $args[0] == "deaktif"){
                    if ($args[0] == "aktif"){
                        $cfgp->set($g->getName(), "aktif");
                    }
                    if ($args[0] == "deaktif"){
                        $cfgp->set($g->getName(), "deaktif");
                    }
                    $cfgp->save();
                    $g->sendMessage("§aDurumunuz §c".$args[0]." §aolarak güncellendi");
                }else{
                    $g->sendMessage("§cKullanım: /manuelsp aktif/deaktif");
                }
            }else{
                $g->sendMessage("§cKullanım: /manuelsp aktif/deaktif");
            }
        }
        if ($cmd->getName() == "spmarket"){
            $this->SPMarketForm($g);
        }
        return true;
    }

    public function onPlace(BlockPlaceEvent $event){
        $item = $event->getItem();
        $block = $event->getBlock();
        $g = $event->getPlayer();
        $cfgsp = new Config($this->getDataFolder()."configsp.yml");
        if ($item->getId() == 16 OR $item->getId() == 15 OR $item->getId() == 56 OR $item->getId() == 129 OR $item->getId() == 14){
            if ($item->getId() == 16){//kömür
                if ($item->getCustomName() == "§cKömür Spawner"){
                    $cfgsp->set($block->getPosition()->getX()."-".$block->getPosition()->getY()."-".$block->getPosition()->getZ()."-".$g->getWorld()->getFolderName(), "".$g->getName()."-263-CoalSP");
                    $cfgsp->save();
                    $g->sendPopup("§aSpawner Başarıyla Kuruldu");
                }
            }elseif($item->getId() == 15){//demir
                if ($item->getCustomName() == "§cDemir Spawner"){
                    $cfgsp->set($block->getPosition()->getX()."-".$block->getPosition()->getY()."-".$block->getPosition()->getZ()."-".$g->getWorld()->getFolderName(), "".$g->getName()."-265-IronSP");
                    $cfgsp->save();
                    $g->sendPopup("§aSpawner Başarıyla Kuruldu");
                }
            }elseif($item->getId() == 56){//elmas
                if ($item->getCustomName() == "§cElmas Spawner"){
                    $cfgsp->set($block->getPosition()->getX()."-".$block->getPosition()->getY()."-".$block->getPosition()->getZ()."-".$g->getWorld()->getFolderName(), "".$g->getName()."-264-DiaSP");
                    $cfgsp->save();
                    $g->sendPopup("§aSpawner Başarıyla Kuruldu");
                }
            }elseif($item->getId() == 129){//emerald
                if ($item->getCustomName() == "§cZümrüt Spawner"){
                    $cfgsp->set($block->getPosition()->getX()."-".$block->getPosition()->getY()."-".$block->getPosition()->getZ()."-".$g->getWorld()->getFolderName(), "".$g->getName()."-388-EmeraldSP");
                    $cfgsp->save();
                    $g->sendPopup("§aSpawner Başarıyla Kuruldu");
                }
            }elseif($item->getId() == 14){//gold
                if ($item->getCustomName() == "§cAltın Spawner"){
                    $cfgsp->set($block->getPosition()->getX()."-".$block->getPosition()->getY()."-".$block->getPosition()->getZ()."-".$g->getWorld()->getFolderName(), "".$g->getName()."-266-GoldSP");
                    $cfgsp->save();
                    $g->sendPopup("§aSpawner Başarıyla Kuruldu");
                }
            }
        }
    }

    public function onBreak(BlockBreakEvent $event){
        $g = $event->getPlayer();
        $item = $event->getItem();
        $block = $event->getBlock();
        $level = $g->getWorld();
        $cfgsp = new Config($this->getDataFolder()."configsp.yml");
        $cfgp = new Config($this->getDataFolder()."configp.yml");
        if ($cfgsp->get($block->getPosition()->getX() . "-" . $block->getPosition()->getY() . "-" . $block->getPosition()->getZ()."-".$g->getWorld()->getFolderName())) {
            $spcfgsi = explode("-", $cfgsp->get($block->getPosition()->getX() . "-" . $block->getPosition()->getY() . "-" . $block->getPosition()->getZ()."-".$g->getWorld()->getFolderName()));
            if ($cfgp->get($g->getName()) == "aktif"){
                if ($spcfgsi[0] == $g->getName()) {
                    $event->cancel();
                    $level->dropItem(new Vector3($block->getPosition()->getX(), $block->getPosition()->getY()-1, $block->getPosition()->getZ()), ItemFactory::getInstance()->get($spcfgsi[1], 0, 1));
                }else{
                    $event->cancel();
                    $g->sendMessage("§cBaşkasının Spawnerını Kıramazsın");
                }
            }else{
                if ($spcfgsi[0] == $g->getName()){
                    $event->uncancel();
                    $cfgsp->remove($block->getPosition()->getX() . "-" . $block->getPosition()->getY() . "-" . $block->getPosition()->getZ()."-".$g->getWorld()->getFolderName());
                    $cfgsp->save();
                    if ($spcfgsi[2] == "CoalSP"){
                        $coalsp = ItemFactory::getInstance()->get(16,0,1);
                        $coalsp->setCustomName("§cKömür Spawner");
                        $coalsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
                        $g->getInventory()->addItem($coalsp);
                    }elseif ($spcfgsi[2] == "IronSP"){
                        $ironsp = ItemFactory::getInstance()->get(15,0,1);
                        $ironsp->setCustomName("§cDemir Spawner");
                        $ironsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
                        $g->getInventory()->addItem($ironsp);
                    }elseif ($spcfgsi[2] == "DiaSP"){
                        $diasp = ItemFactory::getInstance()->get(56,0,1);
                        $diasp->setCustomName("§cElmas Spawner");
                        $diasp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
                        $g->getInventory()->addItem($diasp);
                    }elseif ($spcfgsi[2] == "EmeraldSP"){
                        $emeraldsp = ItemFactory::getInstance()->get(129,0,1);
                        $emeraldsp->setCustomName("§cZümrüt Spawner");
                        $emeraldsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
                        $g->getInventory()->addItem($emeraldsp);
                    }elseif ($spcfgsi[2] == "GoldSP"){
                        $goldsp = ItemFactory::getInstance()->get(14,0,1);
                        $goldsp->setCustomName("§cAltın Spawner");
                        $goldsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
                        $g->getInventory()->addItem($goldsp);
                    }
                }else{
                    $event->cancel();
                    $g->sendMessage("§cBaşkasının Spawnerını Kıramazsın");
                }
            }
        }

    }

    public function GiveSP(string $gname, $typeSP, int $count){
        $g = Server::getInstance()->getPlayerByPrefix($gname);

        $coalsp = ItemFactory::getInstance()->get(16,0,$count);
        $coalsp->setCustomName("§cKömür Spawner");
        $coalsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
        $coalsp->setLore([0 => "Spawnerı Aktif Etmek için Yere Koy"]);

        $ironsp = ItemFactory::getInstance()->get(15,0,$count);
        $ironsp->setCustomName("§cDemir Spawner");
        $ironsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
        $ironsp->setLore([0 => "Spawnerı Aktif Etmek için Yere Koy"]);

        $diasp = ItemFactory::getInstance()->get(56,0,$count);
        $diasp->setCustomName("§cElmas Spawner");
        $diasp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
        $diasp->setLore([0 => "Spawnerı Aktif Etmek için Yere Koy"]);

        $emeraldsp = ItemFactory::getInstance()->get(129,0,$count);
        $emeraldsp->setCustomName("§cZümrüt Spawner");
        $emeraldsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
        $emeraldsp->setLore([0 => "Spawnerı Aktif Etmek için Yere Koy"]);

        $goldsp = ItemFactory::getInstance()->get(14,0,$count);
        $goldsp->setCustomName("§cAltın Spawner");
        $goldsp->getNamedTag()->setTag(Item::TAG_ENCH,  new ListTag([]));
        $goldsp->setLore([0 => "Spawnerı Aktif Etmek için Yere Koy"]);

        if ($typeSP == "coal" or $typeSP == "iron" or $typeSP == "diamond" or $typeSP == "emerald" or $typeSP == "gold"){
            if ($typeSP == "coal"){
                $g->getInventory()->addItem($coalsp);
            }elseif ($typeSP == "iron"){
                $g->getInventory()->addItem($ironsp);
            }elseif ($typeSP == "diamond"){
                $g->getInventory()->addItem($diasp);
            }elseif ($typeSP == "emerald"){
                $g->getInventory()->addItem($emeraldsp);
            }elseif ($typeSP == "gold"){
                $g->getInventory()->addItem($goldsp);
            }
        }
    }

    public function SPMarketForm(Player $g){
        $form = new SimpleForm(function(Player $g, $data = null){
            if($data === null){
                return true;
            }
            switch($data) {
                case 0:
                    if (EconomyAPI::getInstance()->myMoney($g) >= 100000){
                        $this->GiveSP($g->getName(), "coal", 1);
                        EconomyAPI::getInstance()->reduceMoney($g, 100000);
                        $g->sendMessage("§aBaşarıyla 100K Karşılığında Manuel KömürSP Aldın");
                    }else{
                        $g->sendMessage("§cYeterli Paranız Olmadığı İçin İşlem Başarısız");
                    }
                    break;
                case 1:
                    if (EconomyAPI::getInstance()->myMoney($g) >= 250000){
                        $this->GiveSP($g->getName(), "iron", 1);
                        EconomyAPI::getInstance()->reduceMoney($g, 250000);
                        $g->sendMessage("§aBaşarıyla 250K Karşılığında Manuel DemirSP Aldın");
                    }else{
                        $g->sendMessage("§cYeterli Paranız Olmadığı İçin İşlem Başarısız");
                    }
                    break;
                case 3:
                    if (EconomyAPI::getInstance()->myMoney($g) >= 650000){
                        $this->GiveSP($g->getName(), "diamond", 1);
                        EconomyAPI::getInstance()->reduceMoney($g, 650000);
                        $g->sendMessage("§aBaşarıyla 650K Karşılığında Manuel ElmasSP Aldın");
                    }else{
                        $g->sendMessage("§cYeterli Paranız Olmadığı İçin İşlem Başarısız");
                    }
                    break;
                case 2:
                    if (EconomyAPI::getInstance()->myMoney($g) >= 350000){
                        $this->GiveSP($g->getName(), "gold", 1);
                        EconomyAPI::getInstance()->reduceMoney($g, 350000);
                        $g->sendMessage("§aBaşarıyla 200K Karşılığında Manuel AltınSP Aldın");
                    }else{
                        $g->sendMessage("§cYeterli Paranız Olmadığı İçin İşlem Başarısız");
                    }
                    break;
                case 4:
                    if (EconomyAPI::getInstance()->myMoney($g) >= 865000){
                        $this->GiveSP($g->getName(), "emerald", 1);
                        EconomyAPI::getInstance()->reduceMoney($g, 865000);
                        $g->sendMessage("§aBaşarıyla 865K Karşılığında Manuel ZümrütSP Aldın");
                    }else{
                        $g->sendMessage("§cYeterli Paranız Olmadığı İçin İşlem Başarısız");
                    }
                    break;

            }
        });
        $form->setTitle("§6OtoSP Market Menüsü");
        $form->addButton("KömürSP - 100K");
        $form->addButton("DemirSP - 250K");
        $form->addButton("AltınSP - 350K");
        $form->addButton("ElmasSP - 650K");
        $form->addButton("Zümrüt - 865");
        $form->sendToPlayer($g);
    }

    
}
?>