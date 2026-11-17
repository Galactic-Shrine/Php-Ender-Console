<?php declare(strict_types=1);
/*
 * This file is part of Ender\Console.
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 */
namespace GalacticShrine\Ender\Console\Command;

use GalacticShrine\Ender\Console\Input\Input;
use GalacticShrine\Ender\Console\Output\OutputInterface;

/** 
 * New structured-input command contract; legacy CommandInterface remains supported.
 * 
 * Nouveau contrat de commande à entrée structurée ; l'interface CommandInterface héritée reste prise en charge.
 */
interface InputCommandInterface {

    public function GetName(): string;

    public function GetDescription(): string;

    public function ExecuteInput(Input $Input, OutputInterface $Output): int;
}
