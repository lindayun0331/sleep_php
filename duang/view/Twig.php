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
namespace Duang\view;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;
/**
 * Class Blade
 * @package Duang\view
 */
class Twig
{
    /**
     * @var array
     */
    protected static $_vars = [];

    /**
     * @param $name
     * @param null $value
     */
    public static function assign($name, $value = null)
    {
        static::$_vars += \is_array($name) ? $name : [$name => $value];
    }

    /**
     * @param $template
     * @param $vars
     * @param string $app
     * @return mixed
     */
    public static function render($template, $vars, $app = null)
    {
        global $_REQ;
        static $views = [], $view_suffix,$viewconfig=[];
        //将模板文件的后缀搞成hum
        $view_suffix = $view_suffix ? : \config('view.view_suffix', 'hum');
        //查询走的多应用的中的哪一个比如是web的那么request()->app就会是web 这个时候你可以指定调用哪个应用下的模板路径，比如wechat
        //如果需要指定某个应用的木板路径那么调用末班时候的view()方法中的第三个参数就必须是传入的多应用中的名称
        //配置缓存信息
        $viewconfig = \config('view.options', []);
        $viewconfig['cache'] = base_path().'/runtime/views';
        $app = $app === null ? \request()->app : $app;
        $getpath = explode("/",request()->path());
        if($getpath[2]=='develop'){//如果是模块路由的话读取模板路径就从模块内的view进行
            $objkey = md5($getpath[1].$getpath[2].$getpath[4]);
            $view_path = \develop_path($getpath[4]). '/view/';
        }else{//如果是普通路由的话则直接从多应用内的view进行读取
            $objkey = md5($getpath[1].$getpath[2]);
            $view_path = $app === '' ? \app_path(). '/view/' : \app_path(). "/$app/view/";
        }
        //这里逻辑是通过一个MD5生成的32位的key去做页面的key，如果不存在就去生成
        if (!isset($views[$objkey])) {
            
            $tmplepath = new FilesystemLoader($view_path);
            $views[$objkey] = new Environment($tmplepath, $viewconfig);
        }
        $vars += static::$_vars;
        $content = $views[$objkey]->render("$template.$view_suffix", $vars);
        static::$_vars = [];
        return $content;
    }
}