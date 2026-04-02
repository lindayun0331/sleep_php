<?php
namespace Duang;

use Duang\App;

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

class Middleware
{
    /**
     * @var array
     */
    protected static $_instances = [];

    /**
     * @param $all_middlewares
     */
    public static function load($all_middlewares)
    {
         foreach ($all_middlewares as $app_name => $middlewares) {
            foreach ($middlewares as $class_name) {
                //中间件类中必须包含process方法
                if (\method_exists($class_name, 'process')) {
                    //这里没有埒街道为应该是注入之类的吧
                    static::$_instances[$app_name][] = [App::container()->get($class_name), 'process'];
                } else {
                    // @todo Log
                    echo "middleware $class_name::process not exsits\n";
                }
            }
        }
    }

    /**
     * @param $app_name
     * @param bool $with_global_middleware
     * @return array
     */
    public static function getMiddleware($app_name, $with_global_middleware = true)
    {
        $global_middleware = $with_global_middleware && isset(static::$_instances['']) ? static::$_instances[''] : [];
        if ($app_name === '') {
            return \array_reverse($global_middleware);
        }
        $app_middleware = static::$_instances[$app_name] ?? [];
        return \array_reverse(\array_merge($global_middleware, $app_middleware));
    }

    /**
     * @param $app_name
     * @return bool
     */
    public static function hasMiddleware($app_name)
    {
        return isset(static::$_instances[$app_name]);
    }
}
