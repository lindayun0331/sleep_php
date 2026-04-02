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

class Signal
{
    public static $_conbysignalid = [];//业务进程通道表
    public static $_signalwork = null;
    public static $_binding = [];//业务进程及客户端关系映射表
    public function onWorkerStart(Worker $worker)
    {
        static::$_signalwork = $worker;
        // echo("【signalSocket】is start!\n");
    }
    public function onConnect(TcpConnection $connection)
    {
        // echo "onConnect1\n";
    }

    public function onWebSocketConnect(TcpConnection $connection, $http_buffer)
    {
         echo("新业务进程连接到了通信进程!\n");
    }

    public function onMessage(TcpConnection $connection, $data)
    {
        $data = json_decode($data, true);
       
        switch ($data['sendtype']) {
            case 1: //单聊事件
                static::ChatAlone($connection, $data);
                break;
            case 2: //群聊事件
                static::ChatGroup($connection, $data);
                break;
            case 3:

                break;
            case 4:

                break;
            case 5:

                break;
            case 6:

                break;
            case 7:

                break;
            case 8:

                break;
            case 9: //上线事件
                static::Online($connection, $data);
                break;
            case 10:

                break;
            case 11:
                // static::Offline($connection, $data);
                break;
            default:
                echo ('call le ge nothing');
        }
    }

    //1发送到单聊
    public static function ChatAlone($connection, $data)
    {
        if(empty($data['tosignalid'])){//如果不存在发送对应的进程
            //先查询客户端对业务进程映射表确定客户端在哪一个进程中
            //再根据进程id获取进程链接实例并进行推送          
            if(!empty(static::$_binding[$data['touid']])){//防止出错
                if(isset(static::$_conbysignalid[static::$_binding[$data['touid']]])){
                static::$_conbysignalid[static::$_binding[$data['touid']]]->send(json_encode($data));
             }
            }
            
        }else{//存在待发送的进程id
            if(isset(static::$_conbysignalid[$data['tosignalid']])){
                static::$_conbysignalid[$data['tosignalid']]->send(json_encode($data));
            }
        }
    }

    //2发送到群聊，因为这是通信进程，本质上并没有群组的概念所以复用单聊，这里可以做一下信息的处理我们目前直接调用单聊事件
    public static function ChatGroup($connection, $data)
    {
        static::ChatAlone($connection, $data);
    }

    //9上线事件处理
    public static function Online($connection, $data)//客户端或业务线程上线
    {
        if(!isset(static::$_conbysignalid[$data['signalid']]))//注册业务进程（不存在该业务进程绑定信息并且是注册事件）
        {
            /* 保存signalid到connection的映射，这样可以方便的通过signalid查找connection，
            * 实现针对特定signalid推送数据
            */
            static::$_conbysignalid[$data['signalid']] = $connection;
            $connection->send(json_encode(['binding'=>static::$_binding,'sendtype'=>11]));//返回全部绑定的用户信息映射表
        }
        if(isset(static::$_conbysignalid[$data['signalid']])){//注册客户端生成业务进程映射表（存在该业务进程信息并且是注册事件）
            static::$_binding[$data['uid']]=$data['signalid'];//对客户端和信道进行绑定
            foreach(static::$_conbysignalid as $connection){//绑定后对所有的业务进程进行通知
                $connection->send(json_encode(['binding'=>[$data['uid']=>$data['signalid']],'sendtype'=>11]));
            }
        }
    }
    public function onClose(TcpConnection $connection)
    {
        $key = array_search($connection, static::$_conbysignalid);
        unset(static::$_conbysignalid[$key]);
        echo $key."onClose\n";
    }
    
}
