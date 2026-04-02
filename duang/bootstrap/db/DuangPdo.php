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

namespace Duang\bootstrap\db;

use Duang\Bootstrap;
use Workerman\Worker;
use PDO;
use Duang\bootstrap\db\Medoo;

/**
 * Class Laravel
 * @package Duang\bootstrap\db
 */
class DuangPdo implements Bootstrap
{
    public static $_DataDrive = []; //数据库实例
    /**
     * @param Worker $worker
     *
     * @return void
     */
    public static function start($worker)
    {
        //获取数据库配置信息
        $database = config('database.connections.mysql');
        static::$_DataDrive = new Medoo([
            'database_type' => $database['driver'],
            'database_name' => $database['database'],
            'server' => $database['host'],
            'username' => $database['username'],
            'password' => $database['password'],

            // [optional]
            'charset' => $database['charset'],
            'port' => $database['port'],

            // [optional] Table prefix
            'prefix' => $database['prefix'],

            // [optional] Enable logging (Logging is disabled by default for better performance)
            'logging' => true,

            // [optional] MySQL socket (shouldn't be used with server and port)
            'socket' => $database['unix_socket'],

            // [optional] driver_option for connection, read more from http://www.php.net/manual/en/pdo.setattribute.php
            'option' => [
                PDO::ATTR_CASE => PDO::CASE_NATURAL
            ],

            // [optional] Medoo will execute those commands after connected to the database for initialization
            'command' => [
                'SET SQL_MODE=ANSI_QUOTES'
            ]
        ]);
    }

    public static function pdo_get($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->get($tablename, $columns, $where);
    }


    public static function pdo_getall($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->select($tablename, $columns, $where);
    }

    public static function pdo_join($tablename, $join = array(), $columns = array(), $where = array())
    {
        return static::$_DataDrive->select($tablename, $columns, $where);
    }

    public static function pdo_insert($tablename, $data = array())
    {
        static::$_DataDrive->insert($tablename, $data);
        return static::$_DataDrive->id();
    }

    public static function pdo_update($tablename, $data = array(), $where = array())
    {
        $row  = static::$_DataDrive->update($tablename, $data, $where);
        return $row->rowCount();
    }


    public static function pdo_delete($tablename, $where = array())
    {
        $row  = static::$_DataDrive->delete($tablename, $where);
        return $row->rowCount();
    }

    public static function pdo_has($tablename, $where = array())
    {
        return static::$_DataDrive->has($tablename, $where);
    }

    // public static function pdo_action(function ($database){})
    // {
    //     return static::$_DataDrive->action(function ($database) {
    //         static::$_DataDrive->insert("account", [
    //             "name" => "foo",
    //             "email" => "bar@abc.com"
    //         ]);

    //         static::$_DataDrive->delete("account", [
    //             "user_id" => 2312
    //         ]);

    //         // If you want to  find something wrong, just return false to rollback the whole transaction.
    //         if ($database->has("post", ["user_id" => 2312])) {
    //             return false;
    //         }
    //     });
    // }

    public static function pdo_rand($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->rand($tablename, $columns, $where);
    }

    public static function pdo_count($tablename, $where = array())
    {
        return  static::$_DataDrive->count($tablename, $where);
    }


    public static function pdo_max($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->max($tablename, $columns, $where);
    }

    public static function pdo_min($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->min($tablename, $columns, $where);
    }

    public static function pdo_avg($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->avg($tablename, $columns, $where);
    }


    public static function pdo_sum($tablename, $columns = array(), $where = array())
    {
        return static::$_DataDrive->sum($tablename, $columns, $where);
    }

    public static function pdo_query($sql)
    {
        return static::$_DataDrive->query($sql);
    }
}
