<?php
class report extends LightModule
{
    public function list($request) // 查看人员睡眠记录
    {
        $data = $request->all();
        if ($data['search']['personName']) {
            $search['personName[~]'] = $data['search']['personName'];
        }
        if ($data['search']['bedCode']) {
            $search['bedCode[~]'] = $data['search']['bedCode'];
        }
        if ($data['search']['phone_number']) {
            $search['phone_number[~]'] = $data['search']['phone_number'];
        }
        if ($data['search']['sleep_date']) {
            $search['sleep_date'] = strtotime($data['search']['sleep_date']);
        }
        $search['ORDER'] = ["id" => "DESC"];
        $all = pdo_getall('report', 'id', $search);
        $search['LIMIT'] = [($data['page'] - 1) * $data['size'], $data['size']];
        $list = pdo_getall('report', '*', $search);
        if ($list) {
            foreach ($list as &$value) {
                $value['sleep_date'] = date("Y-m-d", $value['sleep_date']);
                // $value['sleep_time'] = date("H:i", $value['sleep_time']);
                // $value['wakeTime'] = date("H:i", $value['wakeTime']);
                // 单位分钟 计算 成小时 + 分钟 
                // 小时为0时不显示 只显示分钟                    
                $value['full_sleep_time'] = getHourAndMinute($value['full_sleep_time']); //睡眠总时长
                $value['wake_time'] = getHourAndMinute($value['wake_time']); //清醒
                $value['light_sleep_time'] = getHourAndMinute($value['light_sleep_time']); //浅睡
                $value['deep_sleep_time'] = getHourAndMinute($value['deep_sleep_time']); //深睡
                $value['full_leave_bed_times'] = getHourAndMinute($value['full_leave_bed_times']); //离床时长
                $value['incubation'] = getHourAndMinute($value['incubation']); //潜伏期
                // 睡眠质量    0无 1睡眠质量好 2睡眠质量一般 3睡眠差
                if ($value['quality'] == '0') {
                    $value['quality'] = '无';
                } elseif ($value['quality'] == '1') {
                    $value['quality'] = '优';
                } elseif ($value['quality'] == '2') {
                    $value['quality'] = '良';
                } elseif ($value['quality'] == '3') {
                    $value['quality'] = '差';
                }
                if ($value['breath_data']) {
                    $value['breath_data'] = json_decode($value['breath_data'], true);
                    // 得到最大和最小的数据
                    $value['max_breath_rate'] = max($value['breath_data']);
                    // 过滤数组中的0的值
                    $value['min_breath_rate'] = min(array_filter($value['breath_data']));
                    $value['avg_breath_rate'] = round(array_sum($value['breath_data']) / count($value['breath_data']), 0);
                }
                if ($value['heart_data']) {
                    $value['heart_data'] = json_decode($value['heart_data'], true);
                    // 得到最大和最小的数据
                    $value['max_heart_rate'] = max($value['heart_data']);
                    $value['min_heart_rate'] = min(array_filter($value['heart_data']));
                    $value['avg_heart_rate'] = round(array_sum($value['heart_data']) / count($value['heart_data']), 0);
                }
                unset($value['breath_data']);
                unset($value['heart_data']);
                unset($value['breath_times']);
                unset($value['heart_times']);
            }
            unset($value); // 解除引用
        }
        return json(['code' => 200, 'msg' => 'success', 'data' => ['total' => count($all), 'list' => $list]]);
    }
    public function sleepData($request) // 查看个人睡眠记录
    {
        $data = $request->all();
        $list = pdo_getall('report', '*', ['phone_number' => $data['phone_number']]);
        if ($list) {
            return json(['code' => 200, 'msg' => 'success', 'data' => $list]);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '暂无睡眠数据']);
        }
    }
}
