<?php
class dataApi extends LightModule
{
    public function get_sleepdata($request) //数据推送
    {
        $data = $request->all();
        // 模拟数据
        $devices = pdo_getall('devices', ['device_id', 'bedCode', 'phone_number', 'bedTime', 'stages']);
        // 查找用户
        $users = pdo_getall('user', ['name', 'phone_number']);
        // 查找昨天的睡眠数据
        $users = pdo_getall('user', ['name', 'phone_number']);
        foreach ($devices as $key => $value) {
            if ($devices[$key]['stages']) {
                $devices[$key]['stages'] = json_decode($devices[$key]['stages'], true);
            }
            $devices[$key]['name'] = null;
            foreach ($users as $userValue) {
                if ($value['phone_number'] == $userValue['phone_number']) {
                    $devices[$key]['name'] = $userValue['name'];
                    $devices[$key]['heart_breath'] = null; //未插入数据库      
                }
            }
            get_deviceData($devices[$key]);
        }
    }
}
