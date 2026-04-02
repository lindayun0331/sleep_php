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
use Illuminate\Database\Capsule\Manager;


/**
 * mysql心跳。定时发送一个查询，防止mysql连接长时间不活跃被mysql服务端断开。
 * 默认不开启，如需开启请到 config/bootstrap.php中添加 Duang\bootstrap\db\Heartbeat::class,
 * @package Duang\bootstrap\db
 */
class Heartbeat implements Bootstrap
{
  /**
   * @param \Workerman\Worker $worker
   *
   * @return void
   */
  public static function start($worker)
  {
    \Workerman\Timer::add(40, function () {
      pdo_get("user", "*");     
    });
  }
}
