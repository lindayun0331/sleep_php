<?php
/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    Lulu<moralbodhi@gmail.com>
 * @copyright N+ LAB<TIMESCENTER>
 * @link      http://cloud.timescenter.ncn/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */
namespace app\wechat\controller;

use Duang\Http\Request;
use Duang\Develop\BlockUtility;
class Develop
{
    public function index(Request $request,$logic,$block,$action)
    {
        $package = explode("/",$request->path())[1];
        // $_REQ['action'] = $action;
        // $_REQ['block'] = $block;
        // $_REQ['logic'] = $logic;
        // $_REQ['request'] = $request;
        $site = BlockUtility::createModule($package,$logic,$block,$action,$request);        
        if($site->__callfile==3){
            $logicname= "Logic".$logic;
            return $site->$logicname($request,$logic,$block,$action);
        }
        if($site->__callfile==4){
            return $site->$action($request,$logic,$block,$action);
        }
        if($site->__callfile==6){
            return require $site->__define;
        }
        if($site->__callfile==5){//该方法在分组中
            return "请参考路由是否有误";
        }
    }
    public static function send($message){
        // var_dump('这里是develop下的send方法');
        // static::$_conbyuid[$message['touid']]->send(json_encode($message));
    }
}
