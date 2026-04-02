<?php

namespace Develop\Unbounded\library;

use Develop\Unbounded\library\cacheList; //构建缓存
class dataHandling
{
  public static $dataHelper = [];
  public static $data = [];
  static public function trigger($maintriggerType, $triggerType, $trigger) //是否足够触发
  {

    if ($maintriggerType != intval($triggerType)) { //和操作类型不匹配的智能助手直接过滤
      return false;
    }
    if (empty($trigger)) { //如果不存在主表触发信息直接返回true意思是只要是有关他的操作都可以
      return true;
    }
    $fieldValue = json_decode(self::$data['fieldValue'], true); //将提交的数据解压
    $callback = false;
    foreach ($trigger as $key => $value) {
      $choice = false;
      switch ($value['compute']) {
        case '等于':
          $choice = $fieldValue[$value['filed']] == $value['equivalent'][0] ? true : false;
          break;
        case '大于':
          $choice = $fieldValue[$value['filed']] > $value['equivalent'][0] ? true : false;
          break;
        case '大等于':
          $choice = $fieldValue[$value['filed']] >= $value['equivalent'][0] ? true : false;
          break;
        case '小于':
          $choice = $fieldValue[$value['filed']] < $value['equivalent'][0] ? true : false;
          break;
        case '小等于':
          $choice = $fieldValue[$value['filed']] <= $value['equivalent'][0] ? true : false;
          break;
        case '包含':
          $choice = stristr($fieldValue[$value['filed']], $value['equivalent']) != false ? true : false;
          break;
        case '不包含':
          $choice = stristr($fieldValue[$value['filed']], $value['equivalent']) == false ? true : false;
          break;
        case '为空':
          $choice = empty($fieldValue[$value['filed']]) ? true : false;
          break;
      }
      //如果符合匹配结果则返回true如果不符合匹配规则返回false
      if ($choice == false) {
        $callback =  false;
      } else {
        $callback =  true;
      }
    }
    return $callback;
  }




  static public function action($actionSheetId, $action) //是否足够触发目标表(提取全部符合要求的目标表)
  {
    $res = cacheList::getList(['sheetid' => $actionSheetId]);
    $fieldValue = json_decode(self::$data['fieldValue'], true); //将提交的数据解压
    $choice = [];

    foreach ($res['data'] as $key => $value) {

      foreach ($action as $k => $v) {

        if ($v['type'] == 1 && $fieldValue[$v['changeField']] == $value[$v['filed']]) {
          $choice[$key] = $value;
        } elseif (!empty($v['equivalent']) && $v['equivalent'][0] == $value[$v['filed']]) {
          $choice[$key] = $value;
        } else {
          continue;
        }
      }
    }
    return $choice;
  }



  static public function dataHandling($callbackAction, $dataHandlingType, $dataHandling, $actionSheetId) //数据操作结果
  {
    $fieldValue = json_decode(self::$data['fieldValue'], true); //将提交的数据解压
    if ($dataHandlingType == 3) { //改
      foreach ($callbackAction as $key => $value) {
        foreach ($dataHandling as $k => $v) {
          $original = $value[$v['filed']]; //字段源值
          if ($v['type'] == 1) { //判断是匹配原字段
            $submit = $fieldValue[$v['changeField']];
          } elseif (!empty($v['equivalent'])) { //判断匹配自定义值
            $submit = $v['equivalent'][0];
          }
          if ($v['handling'] == 1) { //与原值加和
            $callbackAction[$key][$v['filed']] = $original + $submit;
          }
          if ($v['handling'] == 2) { //与原值相减
            $callbackAction[$key][$v['filed']] = $original - $submit;
          }
          if ($v['handling'] == 3) { //给原字段赋值
            $callbackAction[$key][$v['filed']] = $submit;
          }
        }
        pdo_update('form_value', ['fieldValue' => json_encode($callbackAction[$key])], ['id' => $key]); //修改原表值
        cacheList::setOneList($actionSheetId, json_encode($callbackAction[$key]), $key); //更新原表缓存
      }
    }

    // if ($dataHandlingType == 1) { //增

    // }
    // if ($dataHandlingType == 2) { //删

    // }
  }



  static public function dataHelperList($data) //符合条件的智能助手列表
  {
    self::$dataHelper = pdo_getall('form_dataHelper', '*', ['triggerSheetId' => $data]);
  }




  static public function handle($data, $triggerType) //入口方法  第一个参传入操作的数组，第二个参传入操作类型增删改
  {
    self::$data = $data;
    self::dataHelperList($data['sheetid']);
    foreach (self::$dataHelper as $key => $value) {
      $callback = self::trigger($triggerType, $value['triggerType'], json_decode($value['trigger'], true)); //查看匹配触发主表规则，触发成功返回true否则返回false
      if ($callback == false) { //验证不通过就跳过当前智能助手
        continue;
      }
      $callbackAction =  self::action($value['actionSheetId'], json_decode($value['action'], true)); //匹配符合条件的触发表
      $callbackDataHandling =  self::dataHandling($callbackAction, $value['dataHandlingType'], json_decode($value['dataHandling'], true), $value['actionSheetId']); //匹配符合条件的触发表
    }
  }
}
