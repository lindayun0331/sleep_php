<?php
/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    公子露<moralbodhi@gmail.com>
 * @copyright N+ LAB<TIMESCENTER>
 * @link      http://cloud.timescenter.ncn/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */
namespace Duang;
class Config
{

    /**
     * @var array
     */
    protected static $_config = [];

    /**
     * @param $config_path
     * @param array $exclude_file
     */
    public static function load($config_path, $exclude_file = [])
    {   
        $config = include($config_path . '/config.php');
        static::$_config = $config;
        $exclude_file[] = 'config';
        $filename = scandir($config_path);
        foreach($filename as $k=>$v){
            if($v=="." || $v==".."){continue;}
            $basename = substr($v,0,strpos($v,"."));
            if (\in_array($basename, $exclude_file)) {continue;}
            $config = include($config_path . '/' . $v);
            static::$_config[$basename] = $config;
        }
    }

    /**
     * @param null $key
     * @param null $default
     * @return array|mixed|null
     */
    public static function get($key = null, $default = null)
    {
        if ($key === null) {
            return static::$_config;
        }
        //将字符串通过点分割开来形成数组
        $key_array = \explode('.', $key);
        $value = static::$_config;
        foreach ($key_array as $index) {
            if (!isset($value[$index])) {
                return $default;
            }
            $value = $value[$index];
        }
        return $value;
    }

    /**
     * @param $config_path
     * @param array $exclude_file
     */
    public static function reload($config_path, $exclude_file = [])
    {
        static::$_config = [];
        static::load($config_path, $exclude_file);
    }

}
