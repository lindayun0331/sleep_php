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

namespace process\Signal;

use Workerman\Worker;
use Workerman\Timer;
use Workerman\Connection\TcpConnection;
//使用参考这个 http://doc.workerman.net/faq/send-data-to-client.html
//// 新增加一个属性，用来保存uid到connection的映射(uid是用户id或者客户端唯一标识)
// $worker->uidConnections = array();
class SignalClient
{
    public static $_con = null;
    public static $_callback = null;
    public static $_classfun = null;
    public function __construct($con, $callback, $classfun)
    {
        static::$_con = $con;
        static::$_callback = $callback;
        static::$_classfun = $classfun;
    }
    public function onMessage(TcpConnection $connection, $message)
    {
        //这里指定回调方法对消息进行内部推送http则退给应用让应用自己处理类似微信消息回复或者机器人的方式
        //如果是ws则直接对消息进行调用send方法，直接向对应链接推送该消息
        //php 内置回调函数直接执行传过来的回调参数call_user_func_array(array('ClassA','bc'), array("111", "222"));
        call_user_func([static::$_callback, static::$_classfun], $message);
    }
    public static function send($message)
    {
        static::$_con->send(json_encode($message));
    }
}
