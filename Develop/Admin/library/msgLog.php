<?php

namespace Develop\Unbounded\library;

use app\library\DingTalk;
// use app\library\Cache;

class msgLog
{
  static public function setLog($lastNode, $data)
  {
    $users = pdo_getall('form_person', ['name', 'phone', 'uuid', 'id'], ['id' => $lastNode['selectUser']]);
    foreach ($users as $key => $value) {
      $dingtalk =  pdo_get('dingtalk', 'userid', ['uuid' => $value['uuid']]);
      $datas = [
        'sheetid' => $data['sheetid'],
        'valueid' => $data['valueid'],
        'name' => $data['name'],
        'type' => $lastNode['type'],
        'status' => 1,
        'username' => $value['name'],
        'phone' => $value['phone'],
        'personid' => $value['id'],
        'uuid' => $value['uuid'],
        'lastNode' => json_encode($lastNode),
        'userid' => $data['userid'],
        'timeStmp' => time() * 1000,
      ];
      pdo_insert('form_log', $datas);
      if (!empty($dingtalk)) {
        $msg = [
          "msgtype" => "action_card",
          "action_card" => [
            "title" => $data['name'] . "的通知",
            "markdown" => "![](https://www.timescenter.cn/contantstatic/image/101.jpg)
              " . $value['name'] . ":您好,需要您处理" . $value['name'] . "提请的单据编号为【" . $data['valueid'] . "】的【" . $data['name'] . "】业务，感谢配合  \n\n## 推送时间：&nbsp;&nbsp;&nbsp;" . date('Y-m-d H:i'),
            "single_title" => "查看详情",
            "single_url" => "https://www.timescenter.cn",
          ]
        ];
        DingTalk::asyncSend('1240416925', $dingtalk, $msg);
      }
    }
  }
}
