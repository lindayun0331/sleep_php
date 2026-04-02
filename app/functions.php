<?php

/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 */

use Develop\Admin\library\cacheList;
use app\library\Cache;

function get_hash($data, $salt = '')
{
  return md5(md5($data) . $salt);
}
//DuangToken 加密方法获取登陆秘钥

function enDuangToken($user)
{
  $timer = time();
  $src = array("/", "+", "=");
  $dist = array("_a", "_b", "_c");
  $old = authcode(md5($user['salt'] . $user['id'] . $user['password']) . '|' . $user['id'], 'ENCODE', $timer) . '|' . $timer;
  $new = str_replace($src, $dist, $old);
  return $new;
}
//DuangToken 获取登陆秘钥的解密信息包含一个uid和一个
//$user['salt'].$user['uid'].$user['password']的拼接字符串的MD5值
function deDuangToken($str)
{
  $src = array("_a", "_b", "_c");
  $dist = array("/", "+", "=");
  $old = str_replace($src, $dist, $str);
  // $new  =  base64_decode ( $old );
  $encryptioned = explode('|', $old);
  $encryption = authcode($encryptioned[0], 'DECODE', $encryptioned[1]);
  $data = explode('|', $encryption);
  $data[] = $encryptioned[1];
  return $data;
}
function postLora($data, $url) //数据推送
{
  $data = json_encode($data);
  $headerArray = array("Content-type:application/json;charset='utf-8'", "Accept:application/json");
  $curl = curl_init();
  curl_setopt($curl, CURLOPT_URL, $url);
  curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
  curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
  curl_setopt($curl, CURLOPT_TIMEOUT, 2); //设置超时时间
  curl_setopt($curl, CURLOPT_POST, 1);
  curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
  curl_setopt($curl, CURLOPT_HTTPHEADER, $headerArray);
  curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
  $output = curl_exec($curl);
  curl_close($curl);
  return $output;
}
function post($data, $url) //post推送 设置超时时间5秒钟
{
  $data = json_encode($data);
  $headerArray = array("Content-type:application/json;charset='utf-8'", "Accept:application/json");
  $curl = curl_init();
  curl_setopt($curl, CURLOPT_URL, $url);
  curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
  curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
  curl_setopt($curl, CURLOPT_TIMEOUT, 6); //设置超时时间
  curl_setopt($curl, CURLOPT_POST, 1);
  curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
  curl_setopt($curl, CURLOPT_HTTPHEADER, $headerArray);
  curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
  $output = curl_exec($curl);
  curl_close($curl);
  return $output;
}
//get请求
function curl_get($url, $header = [])
{
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_HTTPGET, true);
  if ($header) {
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
  }
  curl_setopt($ch, CURLOPT_TIMEOUT, 5); //设置超时时间：30s
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE); //忽略ssl检测
  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); //1 或 TRUE 将curl_exec()获取的信息以字符串返回，而不是直接输出。-
  curl_setopt($ch, CURLINFO_HEADER_OUT, true); //TRUE 时追踪句柄的请求字符串，从 PHP 5.1.3 开始可用。这个很关键，就是允许你查看请求header
  $output = curl_exec($ch);
  curl_close($ch);
  return $output;
}

function journal($username, $details) //日志
{
  $journal['username'] = $username;
  $journal['details'] = $details;
  $journal['time'] = date('Y-m-d H:i:s', time());
  pdo_insert('journal', $journal); //存日志
}
function getUserName($request) //获取用户信息
{
  $header = $request->header();
  // 查找用户名
  $user = pdo_get('administrator', ['name', 'loginTime'], ['token' => $header['token']]);
  if ($user) {
    $username = $user['name'];
    if (time() - $user['loginTime'] > 43200) { //超过12小时    
      return 404;
    } else {
      return $username;
    }
  } else {
    return 404;
  }
}
// 根据分钟时间，得到小时和分钟
function getHourAndMinute($time)
{
  $hour = floor($time / 60);
  $minute = $time % 60;
  // 如果$hour为0时，则返回$minute分钟，$minute为0且$hour不为0时，则返回$hour小时
  if ($hour == 0) {
    return $minute . '分钟';
  } else {
    if ($minute == 0) {
      return $hour . '小时';
    } else {
      return $hour . '小时' . $minute . '分钟';
    }
  }
}
function get_deviceData($device) //心率数据
{
  $sleepdata = curl_get('http://192.168.5.77:39016/api/v1/product/device/run_status/date?deviceKey=' . $device['device_id']);
  $sleepdata = json_decode($sleepdata, true);
  $updata['bedStatus'] = 0; //是否有人 
  $updata['status'] = 0; //默认离线  在线状态 1在线 0离线
  $updata['activity'] = 0; //活动等级
  $updata['distance'] = null; //距离 单位cm
  // $updata['signs'] = null; //异常
  $light_sleep_time = null;
  $deep_sleep_time = null;
  $sleep_state = null; //睡眠状态   0深睡1浅睡2清醒3离床
  if ($sleepdata['data']['properties']) {
    $updata['status'] = 1; //在线
    $updata['breath_rate'] = 0; //当前呼吸率数据
    $updata['breath_data'] = []; //呼吸率数据列表
    $updata['breath_times'] = []; //时间列表
    $updata['heart_rate'] = 0; //当前心率数据
    $updata['heart_data'] = []; //心率数据列表
    $updata['heart_times'] = []; //时间列表
    $updata['struggle_flg'] = 0;
    $updata['last_online_time'] = null;


    $insert['phone_number'] = $device['phone_number']; //醒来时间  分钟
    $insert['personName'] = $device['name']; //醒来时间  分钟
    $insert['bedCode'] = $device['bedCode']; //醒来时间  分钟
    $insert['wakeTime'] = 0; //醒来时间  分钟
    $insert['wake_time'] = 0; //清醒时间  分钟
    $insert['full_awake_ratio'] = 0; //清醒时长占比  
    $insert['light_sleep_time'] = 0; //浅睡时长  分钟   
    $insert['full_light_sleep_ratio'] = 0; //浅睡时长占比
    $insert['deep_sleep_time'] = 0; //深睡时长  分钟
    $insert['full_deep_sleep_ratio'] = 0; //深睡时长占比
    $insert['score']  = 0; //睡眠质量得分
    $insert['quality']  = 0; //睡眠质量评级
    $insert['full_sleep_time'] = 0; //睡眠总时长  分钟    
    $insert['full_leave_bed_times'] = 0; //离床时长
    $insert['full_turn_times'] = 0; //翻身次数
    $insert['sleep_abnormal_flg'] = 3; //睡眠异常上报   0睡眠小于4h   1睡眠大于12h  2长时间无人   3无
    $insert['efficiency'] = 0; //睡眠效率 = 浅睡时长占比+深睡时长占比
    $insert['incubation'] = 0; //潜伏期时长
    $insert['larger_Movemont'] = 0; //潜伏期时长
    $insert['small_Movemont'] = 0; //潜伏期时长
    $insert['apnea_times'] = 0; //潜伏期时长
    $insert['heart_data'] = []; //心率数据列表
    $insert['heart_times'] = []; //时间列表
    $insert['breath_data'] = []; //呼吸率数据列表
    $insert['breath_times'] = []; //时间列表
    $insert['breathe_quality'] = 0; //呼吸质量
    if ($device['name']) {
      foreach ($sleepdata['data']['properties'] as $item) {
        if ($item['key'] != 'heart_rate' && $item['key'] != 'breath_rate') {
          unset($item['list']);
          unset($item['timeList']);
        }
        unset($item['unit']);
        unset($item['type']);
        if ($item['key'] == 'activity') { //活动等级 0无人 1静止 2活跃
          $updata['last_online_time'] = $item['time'];
          $updata['activity'] = $item['value'];
          if ($item['value'] > 0) {
            $updata['bedStatus'] = 1; //人体信息 1有人 0无人
          }
        }
        if ($item['key'] == 'heart_rate') { //心率数据  
          $updata['heart_rate'] = $item['value'];
          $updata['heart_data'] = $item['list'];
          foreach ($item['timeList'] as $value) {
            $updata['heart_times'][] = date('H:i:s', $value);
          }
          $insert['heart_data'] = json_encode($updata['heart_data']);
          $insert['heart_times'] = json_encode($updata['heart_times']);
          // var_dump($updata['activity'],$item['value']);
          if ($item['value'] > 0) {
            $updata['bedStatus'] = 1; //人体信息 1有人 0无人
            if ($updata['activity'] == 0) {
              $updata['activity'] = 1;
            }
            $bedTime = date('H:i', $item['time']);
            // 判断人晚上入床后的时间
            if (($bedTime < '08:00' || $bedTime > '10:00') && $device['bedTime'] == 0) {
              $updata['bedTime'] = $bedTime;
            }
          }
        }

        if ($item['key'] == 'breath_rate') { //呼吸率数据

          $updata['breath_rate'] = $item['value'];
          $updata['breath_data'] = $item['list'];
          foreach ($item['timeList'] as $value) {
            $updata['breath_times'][] = date('H:i:s', $value);
          }
          $insert['breath_data'] = json_encode($updata['breath_data']);
          $insert['breath_times'] = json_encode($updata['breath_times']);
        }

        if ($item['key'] == 'distance') { //距离
          $updata['distance'] = $item['value'];
        }
        if ($item['key'] == 'sleep_struggle_flg') { //异常挣扎上报
          $updata['struggle_flg'] = $item['value'];
        }
        if ($item['key'] == 'awake_time') { //清醒时间
          $insert['wake_time'] = $item['value'];
          $wake_time = $item['time'];
        }
        if ($item['key'] == 'full_awake_ratio') { //清醒时长占比 0
          $insert['full_awake_ratio'] = $item['value'];
        }
        if ($item['key'] == 'light_sleep_time') { //浅睡时间
          $insert['light_sleep_time'] = $item['value'];
          $light_sleep_time = $item['time'];
        }
        if ($item['key'] == 'deep_sleep_time') { //深睡时间
          $insert['deep_sleep_time'] = $item['value'];
          $deep_sleep_time = $item['time'];
        }
        if ($item['key'] == 'full_light_sleep_ratio') { //浅睡时长占比 0
          $insert['full_light_sleep_ratio'] = $item['value'];
        }
        if ($item['key'] == 'full_deep_sleep_ratio') { //深睡时长占比 0
          $insert['full_deep_sleep_ratio'] = $item['value'];
        }
        if ($item['key'] == 'full_sleep_quality_rating') { //睡眠质量评级
          $insert['quality'] = $item['value'];
        }
        if ($item['key'] == 'full_sleep_quality_val') { //眠质量得分 0
          $insert['score'] = $item['value'];
          if ($item['value'] > 0) {
            $insert['wakeTime'] = $item['time'];
          }
        }
        if ($item['key'] == 'full_sleep_time') { //眠总时长 0
          $insert['full_sleep_time'] = $item['value'];
        }
        if ($item['key'] == 'full_leave_bed_times') { //离床时长 0
          $insert['full_leave_bed_times'] = $item['value'];
        }
        if ($item['key'] == 'full_turn_times') { //翻身次数 0
          $insert['full_turn_times'] = $item['value'];
        }
        if ($item['key'] == 'full_avg_heart_rate') { //平均心跳
          $insert['full_avg_heart_rate'] = $item['value'];
        }
        if ($item['key'] == 'avg_heart_rate') { //平均心率
          $insert['avg_heart_rate'] = $item['value'];
          if ($item['value'] > 0) {
            check_heart($device, $item['value']); // 检查心率
          }
        }
        if ($item['key'] == 'avg_breath_rate') { //平均呼吸率
          $insert['avg_breath_rate'] = $item['value'];
          if ($item['value'] > 0) {
            $insert['breathe_quality'] = check_breath($device, $item['value']); // 检查呼吸率
          }
        }
        if ($item['key'] == 'sleep_abnormal_flg') { //睡眠异常上报
          $insert['sleep_abnormal_flg'] = $item['value'];
        }
        if ($item['key'] == 'larger_Movemont') { //小幅度体动占比
          $insert['larger_Movemont'] = $item['value'];
        }
        if ($item['key'] == 'small_Movemont') { //睡眠时长
          $insert['small_Movemont'] = $item['value'];
        }
        if ($item['key'] == 'apnea_times') { //呼吸暂停次数
          $insert['apnea_times'] = $item['value'];
        }
        if ($item['key'] == 'sleep_state') { //睡眠状态  0深睡1浅睡2清醒3离床
          $sleep_state = $item['value'];
        }
      }

      // $sleep_state = 2;
      //   var_dump($insert['wake_time']); //入床时间
      //   var_dump(date('H:i:s',$wake_time - $insert['wake_time'] * 60));
      //  var_dump(date('H:i:s',$wake_time)); 
      // 1754210132
      // var_dump($sleep_state);
      $insert['light_sleep_time'] = 10;
      if ($sleep_state == 2 && $insert['wake_time'] > 0) { //清醒状态
        if ($device['stages'] == null) {
          $start_time = $wake_time - $insert['wake_time'] * 60; //入床时间
          $device['stages'] = [];
          $stage['start'] = $start_time;
          $stage['end'] = $wake_time;
          $stage['label'] = '就寝';
          $stage['type'] = 'incubation';
          $device['stages'][] = $stage;
        } else {
          $count = count($device['stages']);
          if ($device['stages'][$count - 1]['type'] == 'incubation') { // 替换
            $device['stages'][$count - 1]['end'] = $wake_time; //结束
          }
        }
      } elseif ($sleep_state == 1 && $insert['light_sleep_time'] > 0) { //浅睡
        $start_time = $light_sleep_time - $insert['light_sleep_time'] * 60;
        if ($device['stages'] == null) {
          $device['stages'] = [];
          $stage['start'] = $start_time;
          $stage['end'] = $light_sleep_time; //结束时间
          $stage['label'] = '浅睡';
          $stage['type'] = 'light';
          $device['stages'][] = $stage;
        } else {
          // 检查最后一条数据type是否是light
          $count = count($device['stages']);
          if ($device['stages'][$count - 1]['type'] == 'light') { //如果还是浅睡，直接替换end
            $device['stages'][$count - 1]['end'] = $light_sleep_time; //结束时间
          } else {
            $stage['start'] = $start_time;
            $stage['end'] = $light_sleep_time; //结束时间
            $stage['label'] = '浅睡';
            $stage['type'] = 'light';
            $device['stages'][] = $stage;
          }
        }
      } elseif ($sleep_state == 0 && $insert['deep_sleep_time'] > 0) { //深睡
        $start_time = $deep_sleep_time - $insert['deep_sleep_time'] * 60;
        if ($device['stages'] == null) {
          $device['stages'] = [];
          $stage['start'] = $start_time;
          $stage['end'] = $deep_sleep_time; //结束时间
          $stage['label'] = '深睡';
          $stage['type'] = 'deep';
          $device['stages'][] = $stage;
        } else {
          // 检查最后一条数据type是否是deep
          $count = count($device['stages']);
          if ($device['stages'][$count - 1]['type'] == 'deep') { //如果还是深睡，直接替换end
            $device['stages'][$count - 1]['end'] = $deep_sleep_time; //结束时间
          } else {
            $stage['start'] = $start_time;
            $stage['end'] = $deep_sleep_time; //结束时间
            $stage['label'] = '深睡';
            $stage['type'] = 'deep';
            $device['stages'][] = $stage;
          }
        }
      }
      $device['stages'] = json_encode($device['stages']);
      // $insert['wakeTime'] = 1754004600; //起床时间
      if ($insert['score'] > 0 && ($insert['wakeTime'] - $device['endTime']) > 14400) { //判断两次间隔超过4小时存新的睡眠记录
        $insert['device_id'] = $device['device_id'];
        // 插入数据 Report表
        if ($insert['wakeTime'] > strtotime('19:59:59')) {
          // 昨日凌晨时间戳
          $insert['sleep_date'] = strtotime(date('Y-m-d', $insert['wakeTime'] + 86400));
        } elseif ($insert['wakeTime'] < strtotime('08:00:01')) {
          // 凌晨时间戳
          $insert['sleep_date'] = strtotime(date('Y-m-d', $insert['wakeTime']));
        }
        $updata['bedTime'] = 0; //入床时间复位 
        $updata['endTime'] = $insert['wakeTime']; //上次报告结束的时间 
        $insert['incubation'] = getHourAndMinute(round(($insert['wakeTime'] - $device['bedTime']) / 60, 0));
        $insert['wakeTime'] = date('H:i', $insert['wakeTime']);
        $insert['sleep_time'] = date('H:i', $device['bedTime']); //就寝时间
        $insert['stages'] = $device['stages'];  //睡眠阶段
        $device['stages'] = null;
        pdo_insert('report', $insert);
      }
    }
  }
  //  var_dump($device['stage']);
  $updata['stages'] = $device['stages'];
  $updata['breath_data'] = json_encode($updata['breath_data']); //呼吸率数据列表
  $updata['breath_times'] = json_encode($updata['breath_times']); //时间列表
  $updata['heart_data'] = json_encode($updata['heart_data']); //心率数据列表
  $updata['heart_times'] = json_encode($updata['heart_times']); //时间列表  
  $success = pdo_update('devices', $updata, ['device_id' => $device['device_id']]);

  return  200;
}
function check_heart($device, $data) //判断是否异常 1心率高  2心率低
{
  $alarm['alarm_type'] = 0;
  if ($data > 100) {
    $alarm['alert_type'] = 1;
  } elseif ($data < 50) {
    $alarm['alert_type'] = 2;
  }
  if ($alarm['alarm_type'] != 0) {
    $alarm['device_id'] = $device['device_id'];
    $alarm['userName'] = $device['name'];
    $alarm['bedCode'] = $device['bedCode'];
    $alarm['start_time'] = time();
    $alarm['value'] = $data;
    pdo_insert('alarm', $alarm);
  }
}
function check_breath($device, $data) //判断是否异常 3呼吸率高 4呼吸率低
{
  $alarm['alarm_type'] = 0;
  if ($data > 20) {
    $alarm['alert_type'] = 1;
  } elseif ($data < 12) {
    $alarm['alert_type'] = 2;
  }
  if ($alarm['alarm_type'] != 0) {
    $alarm['device_id'] = $device['device_id'];
    $alarm['userName'] = $device['name'];
    $alarm['bedCode'] = $device['bedCode'];
    $alarm['start_time'] = time();
    $alarm['value'] = $data;
    pdo_insert('alarm', $alarm);
  }
  return $alarm['alarm_type'];
}
