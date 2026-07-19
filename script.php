<?php

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;

return new class () implements InstallerScriptInterface {
    private string $minimumJoomla = '6.0.0';
    private string $minimumPhp    = '8.3.0';

    public function install(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function update(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function preflight(string $type, InstallerAdapter $adapter): bool
    {
        if (version_compare(PHP_VERSION, $this->minimumPhp, '<')) {
            Factory::getApplication()->enqueueMessage(
                sprintf(Text::_('JLIB_INSTALLER_MINIMUM_PHP'), $this->minimumPhp),
                'error'
            );

            return false;
        }

        if (version_compare(JVERSION, $this->minimumJoomla, '<')) {
            Factory::getApplication()->enqueueMessage(
                sprintf(Text::_('JLIB_INSTALLER_MINIMUM_JOOMLA'), $this->minimumJoomla),
                'error'
            );

            return false;
        }

        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        if ($type !== 'update') {
            return true;
        }

        $modulePath = JPATH_SITE . '/modules/mod_j51layerslideshow';
        $oldFiles   = [
            $modulePath . '/helper.php',
            $modulePath . '/mod_j51layerslideshow.php',
            $modulePath . '/elements/animatelist.php',
            $modulePath . '/elements/textms.php',
            $modulePath . '/elements/textpercent.php',
            $modulePath . '/elements/textpx.php',
        ];

        foreach ($oldFiles as $file) {
            if (is_file($file)) {
                File::delete($file);
            }
        }

        foreach ([$modulePath . '/css', $modulePath . '/field', $modulePath . '/js'] as $folder) {
            if (is_dir($folder)) {
                Folder::delete($folder);
            }
        }

        return true;
    }
};
