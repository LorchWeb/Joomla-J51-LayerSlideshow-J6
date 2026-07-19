<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_j51layerslideshow
 *
 * @copyright   Copyright (C) 2019 Joomla51
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\Service\Provider\Module as ModuleServiceProvider;
use Joomla\CMS\Extension\Service\Provider\ModuleDispatcherFactory as ModuleDispatcherFactoryServiceProvider;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->registerServiceProvider(
            new ModuleDispatcherFactoryServiceProvider('\\Joomla\\Module\\J51LayerSlideshow')
        );
        $container->registerServiceProvider(new ModuleServiceProvider());
    }
};
