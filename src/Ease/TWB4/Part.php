<?php

declare(strict_types=1);

/**
 * This file is part of the EaseTWBootstrap4 package
 *
 * https://github.com/VitexSoftware/php-ease-twbootstrap4
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Ease\TWB4;

class Part extends \Ease\Part
{
    /**
     * Vložení náležitostí pro twitter bootstrap.
     */
    public function __construct()
    {
        parent::__construct();
        self::twBootstrapize();
    }

    /**
     * Opatří objekt vším potřebným pro funkci bootstrapu.
     */
    public static function twBootstrapize()
    {
        parent::jQueryze();
        $webPage = \Ease\WebPage::singleton();

        if (isset($webPage->bootstrapCSS)) {
            $webPage->includeCSS($webPage->bootstrapCSS);
        }

        if (isset($webPage->bootstrapJavaScript)) {
            $webPage->includeJavaScript($webPage->bootstrapJavaScript);
        }

        return true;
    }
}
