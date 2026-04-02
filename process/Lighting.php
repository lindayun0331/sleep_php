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

namespace process; //灯控
use Develop\Admin\library\cacheList;
class Lighting
{
  public static function Backdata($data) //电流故障检测
  {
    $str = strstr($data['code'], "9999");
    $str = substr($str, 4);
    pdo_update('backdata', ['isset' => 1], ['id' => $str]);
  }
}
