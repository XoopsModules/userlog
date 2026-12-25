<?php

namespace XoopsModules\Userlog\Plugin;

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @copyright       XOOPS Project (https://xoops.org)
 * @license         http://www.fsf.org/copyleft/gpl.html GNU public license
 * @author          trabis <lusopoemas@gmail.com>
 */

/**
 * Finds the class that knows how one module names its items.
 * A module plugin is class/Plugin/<Dirname>Plugin.php in this module.
 */
class Plugin
{
    public static function getPlugin(string $dirname): ?PluginInterface
    {
        if (!preg_match('/^[a-z0-9_]+$/i', $dirname)) {
            return null;
        }
        $class = __NAMESPACE__ . '\\' . ucfirst(mb_strtolower($dirname)) . 'Plugin';

        return class_exists($class) ? new $class($dirname) : null;
    }
}
