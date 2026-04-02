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

namespace process;

use Workerman\Worker;
use Workerman\Connection\TcpConnection;
use Workerman\Connection\AsyncTcpConnection;
use process\Signal\SignalClient;
use process\Lighting;

class Iot
{
    public static $_conbyuid = [];
    public static $_work = null;
    public static $_signalid = '';
    public static $_binding = []; //业务进程及客户端关系映射表
    public static $_GroupBind = []; //群组id与用户uid映射表
    public function onWorkerStart(Worker $worker)
    {
        $callback = Iot::class;
        $classfun = 'send';
        static::$_signalid = Randomste();
        $con = new AsyncTcpConnection('ws://127.0.1.1:2120');
        $con->onConnect = function ($con) {
            // $con->send('helloDuangsignal');
            
        };
        $SignalClient = new SignalClient($con, $callback, $classfun);
        $con->onMessage = [$SignalClient, 'onMessage'];
        $con->connect();
        $register = ['signalid' => static::$_signalid, 'tosignalid' => static::$_signalid, 'uid' => 'Iot', 'touid' => '', 'type' => '9', 'sendtype' => '9', 'status' => '', 'sendtime' => time(), 'readtime' => ''];
        SignalSend($register); //实例化完成后直接发一条信息把进程id注册到通讯进程
        static::$_work = $worker;
        
        //此处进行群组从数据库读取映射信息  群组id=>uid集合
        // $group =  pdo_getall("group", ['gid', 'guserlist']);
        // foreach ($group as  $value) {
        //     static::$_GroupBind[$value['gid']]  = json_decode($value['guserlist'], true);
        // }
        // echo("【IotSocket】is start!\n");
    }
    public function onConnect(TcpConnection $connection)
    {
        echo "onConnect\n";
    }

    public function onClose(TcpConnection $connection)
    {
        $key = array_search($connection, static::$_conbyuid);
        unset(static::$_conbyuid[$key]);
        // if ($key) {
        //     Lighting::onLine($key);
        // }
        echo $key . "onClose\n";
    }

    public function onWebSocketConnect(TcpConnection $connection, $http_buffer)
    {
        // echo ("【IotSocket】is connected!\n");
    }

    public function onMessage(TcpConnection $connection, $data)
    {
      
        $data = json_decode($data, true);    
        if (!empty($data['uid']) && $data['uid'] != 'web') {
            // pdo_update('gateway', ['signalid' => static::$_signalid], ['number' => $data['uid']]); //更新设备上线，存储signalid
        }
        if (!empty($data['sendtype'])) {
            switch ($data['sendtype']) {
                case 1: //物联网设备间交互
                    static::ChatAlone($connection, $data);
                    break;
                case 9: //上线事件
                    static::Online($connection, $data);
                    break;
                case 11:
                    static::Offline($connection, $data);
                    break;
                default:
                    echo ('call le ge nothing');
            }
        }
        //  $connection->send('fanhui');
    }
    public static function send($message) //来自信号进程的推送
    {
        $message = json_decode($message, true);
        if ($message['sendtype'] == 11) {
            static::$_binding = $message['binding'] + static::$_binding; //业务进程及客户端关系映射表，通过数组合并过程全部合并在一起使用+性能更好 不过没有必要再进行客户端广播了，上下线信息先不实现功能
        }
        if ($message['sendtype'] == 1) {
            if (!empty($message['touid'])) {
                if (isset(static::$_conbyuid[$message['touid']])) { //判断该推送人是否在线
                    static::$_conbyuid[$message['touid']]->send(json_encode($message));
                }
            }
        }
    }
    //单独推送
    public static function ChatAlone($connection, $data)
    {
        if (isset(static::$_conbyuid[$data['touid']])) {
            echo ('zoudexianchengnei');
            static::$_conbyuid[$data['touid']]->send(json_encode($data)); //如果是进程内的直接向对方推送
            // $data['sendtype'] = '10';
            // $connection->send(json_encode($data)); //给发送者信息回执
        } else {
            echo ('zoudetongxunjincheng');
            $data['signalid'] = static::$_signalid;
            if (isset(static::$_binding[$data['touid']])) { //判断该推送人是否在线(可以判断全局用户)
                $data['tosignalid'] =  static::$_binding[$data['touid']];
                SignalSend($data); //如果该用户不在进程内就直接给他跨进程推送
            }
            // $data['sendtype'] = '10';
            // $connection->send(json_encode($data)); //给发送者信息回执
        }
    }
    //9上线事件处理
    public static function Online($connection, $data) //客户端登陆
    {
        if (!isset(static::$_conbyuid[$data['uid']])) {
            static::$_conbyuid[$data['uid']] = $connection;
            // //返回信息说明注册的id是什么
            $data['signalid'] = static::$_signalid;
            // $data['readtime'] = time();
            // $return = 'reg|device|on';
            SignalSend($data); //到通讯进程注册业务进程-客户端映射表
            $connection->send(json_encode($data)); //返回注册信息
        }
    }

    //11下线事件处理
    public static function Offline($connection, $data)
    {
        $connection->close(); //之后会触发onclose事件
    }
}
