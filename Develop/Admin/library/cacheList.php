<?php

namespace Develop\Admin\library;

use app\library\Cache;

class cacheList
{
  static public function setList($data)
  {
    $list = pdo_getall('form_value', ['fieldValue', 'id'], ['sheetid' => $data['sheetid']]);
    $cache = array_column($list, 'fieldValue', 'id');
    foreach ($cache as $key => $value) {
      $cache[$key] = json_decode($value, true);
    }
    $countall = pdo_count('form_value', ['sheetid' => $data['sheetid']]);
    $res = Cache::set('sheet_' . $data['sheetid'], $cache, 0, $countall); //设置key/数据/过期时间/总数
    return $res;
  }
  static public function hasList($data)
  {
    $res = Cache::has('sheet_' . $data['sheetid']);
    return $res;
  }

  static public function getData() //查询报警记录
  {
    $res = Cache::get('sheet_' . 2); //根据sheetid拿缓存
    return $res['data']['list'];
  }
  static public function getApiCache()
  { //获取读取数据的api
    $res = Cache::get('sheet_' . 3);
    return $res['data']['list'];
  }
  static public function addApiCache($data)
  { //获取读取数据的api
    $back = Cache::get('sheet_' . 3);
    $back['data']['list'] = $data;
    Cache::set('sheet_' . 3, $back["data"], time(), $back["countall"]);
  }
  static public function dellight($number) //删除单灯数据
  {
    $back = Cache::get('sheet_' . 2); //根据sheetid拿缓存
    $list = $back['data']['list'];
    if (!empty($list)) {
      $newList = [];
      $back['data']['list'] = $newList;
      Cache::set('sheet_' . 2, $back["data"], time(), $back["countall"]);
    }
  }
  static public function upNumber($number) //更新设备状态数据
  {
    $back = Cache::get('sheet_' . 2); //根据sheetid拿缓存
    $list = $back['data']['list'];
    if (!empty($list)) {
      $newList = [];
      foreach ($list as $key => $value) {
        if ($value['number'] != $number) {
          $newList[] = $value;
        }
      }
      $back['data']['list'] = $newList;
      $back["countall"] = count($list);
      Cache::set('sheet_' . 2, $back["data"], time(), $back["countall"]);
    }
  }
  static public function setCache($key) //创建文件信息
  {
    $res = Cache::get('sheet_' . $key);
    $back['data'] = [];
    $back["countall"] = 0;
    Cache::set('sheet_' . $key, $back["data"], time(), $back["countall"]);
  }
  static public function getCache($key) //查询文件信息
  {
    $res = Cache::get('sheet_' . $key);
    $list = [];
    if ($res) {
      $list = $res['data'];
    }
    return $list;
  }
  static public function deleteCache($key) //删除灯具、探测器文件信息
  {
    $res = Cache::delete('sheet_' . $key);
    return $res;
  }
  static public function getGid($site) //查询某个灯具信息
  {
    $back = Cache::get('sheet_gid'); //根据sheetid拿缓存

    if (!$back || !isset($back['data'])) {
      // 将两个对象转换为数组

      $light = pdo_get('light', ['gid', 'site'], ['site' => $site]);
      if ($light) {
        $back['data'][] = $light;
        Cache::set('sheet_gid', $back["data"], time(), count($back['data']));
        return $light['gid'];
      } else {
        return false; //未改动
      }
    } else {

      foreach ($back['data'] as $value) {
        if ($value['site'] == $site) {

          return $value['gid'];
        }
      }
      $light = pdo_get('light', ['gid', 'site'], ['site' => $site]);
      if ($light) {
        $back['data'][] = $light;
        Cache::set('sheet_gid', $back["data"], time(), count($back['data']));
        return $light['gid'];
      } else {
        return false; //未改动
      }
    }
  }

  // static public function getLight($site, $key) //查询某个灯具信息
  // {
  //   $res = Cache::get('sheet_light' . $key);
  //   $list = [];
  //   if ($res) {
  //     $list = $res['data'];
  //     foreach ($list as $k => $val) {
  //       if ($val['site'] == $site) {
  //         return  $val;
  //       }
  //     }
  //   } else {
  //     return null;
  //   }
  // }
  static public function getSum($key) //查询某个灯具信息
  {
    $res = Cache::get('sheet_Sum' . $key);
    if ($res) {
      return $res['data'];
    } else {
      return null;
    }
  }
  static public function updataSum($site, $key, $power, $time) //查询某个灯具功率记录，电量计算
  {
    if ($power < 5) { //存在关灯时，功率为3、5的值，例外这种数值
      $power = 2;
    }
    // var_dump($power);
    $back = Cache::get('sheet_Sum' . $key);
    $exists = 1; //假设不存在
    if ($back && $back['data']) {
      foreach ($back['data'] as $k => $value) {
        if ($value['site'] == $site) {
          $exists = 3; //存在   
          $reduce = $time - $value['time'];
          $reduce2 = $time - $value['time2'];
          if ($reduce < 1800) {
            $sum = $value['sum'];
            $ave_power = ($value['power'] + $power) / 2000; //当前平均功率,kw
            $sum += round($ave_power * $reduce / 3600, 6); //本次计算的时长h消耗的电量 + 上次的，kw.h 
            if ($reduce2 > 100) { //过去了6分钟后,排除30分钟未更新数据的异常时间，存储一条或更新数据，置零当前累计电量 
              $midnightTimestamp = strtotime(date('Y-m-d', $time));
              // 处理当前历史电量          
              $lastPower = pdo_get('history', 'power', ['time' => $midnightTimestamp]); //查找当天的合计数据记录
              if ($lastPower) {
                $currnet = $lastPower + $sum; // 处理现在历史电量
                //更新总电量  当前和曾经的
                pdo_update('history', ['power' => $currnet],  ['time' => $midnightTimestamp]); //更新新累计的总用电量到合计数据
              } else {
                pdo_insert('history', ['power' => $sum, 'time' => $midnightTimestamp]); //新增一条当天的合计数据记录
              }
              $json['data'] = $sum;
              $json['time'] = date('H', $time);
              $json['time2'] = date('Y-m-d H', $time);
              todayPower($json);
              pdo_delete('history', ['time[<]' => strtotime('-1 year', $time)]); //删除一年前的当天的灯数据
              $sum = 0; //置零当前
              $value['time2'] = $time; //更新时间                 
            }
          } else {
            $sum = 0;
          }
          $value['time'] = $time; //更新时间   
          $value['power'] = $power;
          $value['sum'] = round($sum, 6);
          $back['data'][$k] = $value;
          Cache::set('sheet_Sum' . $key, $back['data'], $time, count($back['data']));
          break;
        }
      }
    }
    // var_dump($exists);
    if ($exists == 1) {
      $item['site'] = $site;
      $item['power'] = 1;
      $item['sum'] = 0.001;
      $item['time'] = $time; //第一次时间，用于计算本次与上次的时间差
      $item['time2'] = $time; //第一次时间，用于计算时间是否过去了30分钟
      $back['data'][] = $item;
      //  return;
      Cache::set('sheet_Sum' . $key, $back['data'], $time, count($back['data']));
    }
  }
  static public function insertValue($data, $key) //更新设备状态数据
  {
    $back = Cache::get('sheet_sensor' . $key); //根据sheetid拿缓存
    if (!$back || !isset($back['data'])) {
      $back['data'][] = $data;
    } else {
      if ($back['data']) {
        $back['data'][] = $data;
      }
    }
    Cache::set('sheet_sensor' . $key, $back['data'], time(), count($back['data']));
  }

  static public function sensorValue($site, $key) //更新设备状态数据
  {
    $back = Cache::get('sheet_sensor' . $key); //根据sheetid拿缓存   
    $time = [];
    $list = [];
    if ($back && $back['data']) {
      foreach ($back['data'] as $key => $value) {
        if ($site == $value['site']) {
          $list[] = $value['value'];
          $time[] = date('H:i', $value['time']);
        }
      }
    }
    $boj['time'] = $time;
    $boj['list'] = $list;
    return $boj;
  }
  static public function setGid($data)
  { //新建网关id
    $back['data'] = $data;
    Cache::set('sheet_gid', $back["data"], time(), count($back['data']));
  }
  static public function renewCache($data, $key) //更新设备状态数据
  {
    $back['data'] = $data;
    Cache::set('sheet_light' . $key, $back["data"], time(), count($back['data']));
  }
  static public function upLightstatus($site, $status, $key) //灯具状态信息
  {
    $back = Cache::get('sheet_light' . $key); //根据sheetid拿缓存
    foreach ($back['data'] as  &$value) {
      if ($value['site'] == $site) {
        $value['status'] = $status;
        break;
      }
    }
    Cache::set('sheet_light' . $key, $back['data'], time(), count($back['data']));
    return;
  }

  static public function getLightData($data, $key) //更新设备状态数据
  {
    $back = Cache::get('sheet_light' . $key); //根据sheetid拿缓存
    $light = null;
    // $ischange = 1; //设备状态有改变  1 第一次存储，存在该设备、需要更新  2存在该设备、需要更新  3存在该设备、不需要更新 4不存在该设备
    if (!$back || !isset($back['data'])) {
      $light = pdo_get('light', ['sid', 'power', 'electric', 'voltage', 'r_voltage', 'r_electric', 'r_power', 'efloat',  'vfloat',  'old', 'old_power'], ['site' => $data['site']]);
      if ($light) {
        if ($data['power'] > $light['r_power']) {
          $light['power'] = $light['r_power'];
        }
        $array1 = get_object_vars((object)$data);
        $array2 = get_object_vars((object)$light);
        // var_dump($array1);
        $back['data'][] = array_merge($array1, $array2);
        Cache::set('sheet_light' . $key, $back["data"], time(), count($back['data']));
      } else {
        return null;
      }
    } else {
      $is = 1; //需要追加设备
      foreach ($back['data'] as  &$value) {
        if ($value['site'] == $data['site']) {
          //灯具状态改变、亮度值改变、功率变化超过5W时，更新灯具缓存到设备表
          if ($data['power'] > $value['r_power']) {
            $value['power'] = $value['r_power'];
          } else {
            $value['power'] = $data['power'];
          }
          $value['electric'] = $data['electric'];
          $value['voltage'] = $data['voltage'];
          $value['bright'] = $data['bright'];
          $is = 2; //存在该设备，不需要追加了
          $light = $value;
          break;
        }
      }

      if ($is == 1) { // 新增设备
        $light = pdo_get('light', ['sid', 'power', 'electric', 'voltage', 'r_voltage', 'r_electric', 'r_power', 'efloat', 'vfloat',  'old', 'old_power'], ['site' => $data['site']]);
        if ($light) {
          $array2 = get_object_vars((object)$light);
          $array1 = get_object_vars((object)$data);
          $newlight = array_merge($array1, $array2);
          $back['data'][] = $newlight;
        } else {
          return null;  //不存在该设备        
        }
      }

      Cache::set('sheet_light' . $key, $back['data'], time(), count($back['data']));
      return $light;
    }
  }
  static public function getOne($sheetid)
  {
    $back = Cache::get('sheet_' . $sheetid); //根据sheetid拿缓存
    if (!isset($back["data"])) {
      return;
    } else {
      $res = end($back["data"]);
      return $res;
    }
  }
  static public function delOneList($sheetid, $id)
  {
    $back = Cache::get('sheet_' . $sheetid); //根据sheetid拿缓存
    unset($back["data"][$id]);
    $res = Cache::set('sheet_' . $sheetid, $back["data"], time(), $back["countall"] + 1); //设置key/数据/过期时间/总数
    return $res;
  }
}
