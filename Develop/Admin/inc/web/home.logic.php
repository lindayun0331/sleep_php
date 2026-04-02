<?php
class home extends LightModule
{
    public function bedRatio($request) // 查看床位比例，在床，离床，空闲 [0,0,0]
    {
        $data = $request->all();
        // 查找所有设备

        $devices = pdo_getall('devices', ['device_id', 'bedStatus', 'phone_number']);
        // foreach ($devices as $key => $value) {
        //     get_heart_breathData($value['device_id']);
        // }
        // 查找所有人
        // 循环处理，找出phone_number为空的设备数量
        $bedCount = [0, 0, 0];
        foreach ($devices as $key => $value) {
            if ($value['phone_number']) {
                if ($value['bedStatus'] == '1') {
                    $bedCount[0]++;
                } else {
                    $bedCount[1]++;
                }
            } else {
                $bedCount[2]++;
            }
        }

        return json(['code' => 200, 'msg' => 'success', 'data' => $bedCount]);
    }
    public function getScore($request) //  查看睡眠得分
    {
        $data = $request->all();

        // 查看今天的睡眠得分
        $report = pdo_getall('report', 'score', ['sleep_date' => strtotime($data['date'])]);
        $score = [0, 0, 0, 0]; //差,中,良,优
        if ($report) {
            foreach ($report as  $value) {
                if ($value < 60) {
                    $score[0]++;
                } elseif ($value >= 60 && $value < 70) {
                    $score[1]++;
                } elseif ($value >= 70 && $value < 85) {
                    $score[2]++;
                } elseif ($value > 85) {
                    $score[3]++;
                }
            }
        }
        return json(['code' => 200, 'msg' => 'success', 'data' => $score]);
    }
    public function getMonthScore($request) //  近一月趋势  睡眠得分
    {
        $data = $request->all();
        // 获取30天以前的凌晨时间戳
        $time = strtotime(date('Y-m-d', strtotime("-30 day")));
        // var_dump($time);
        $report = pdo_getall('report', ['sleep_date', 'score', 'quality'], ['sleep_date[>]' => $time]);
        // 提取sleep_date字段数据
        $sleep_date = array_column($report, 'sleep_date');
        // 过滤掉重复的数据
        $sleep_date = array_unique($sleep_date);
        // 重新排序
        sort($sleep_date);
        $time = [];
        foreach ($sleep_date as $value) {
            $time[] = date('m-d', $value);
        }
        $array1 = [];
        $array2 = [];
        $array3 = [];
        $array4 = [];
        foreach ($sleep_date as $key => $dateValue) {
            $array1[] = 0;
            $array2[] = 0;
            $array3[] = 0;
            $array4[] = 0;
            foreach ($report as $reportValue) {
                if ($reportValue['sleep_date'] == $dateValue) {
                    if ($reportValue['quality'] == '0') {
                        $array1[$key]++;
                    } elseif ($reportValue['quality'] == '3') {
                        $array2[$key]++;
                    } elseif ($reportValue['quality'] == '2') {
                        $array3[$key]++;
                    } elseif ($reportValue['quality'] == '1') {
                        $array4[$key]++;
                    }
                }
            }
        }

        return json(['code' => 200, 'msg' => 'success', 'data' => ['array1' => $array1, 'array2' => $array2, 'array3' => $array3, 'array4' => $array4, 'time' => $time]]);
    }
    public function getReport($request) // 睡眠报告
    {
        $data = $request->all();
        $reportList = pdo_getall('report', '*', ['device_id' => $data['device_id'], 'sleep_date' => strtotime($data['date'])]);
        // 处理下时间
        if ($reportList) {
            foreach ($reportList as $key => &$report) {
                $report['sleep_date'] = date("Y-m-d", $report['sleep_date']);
                // 单位分钟 计算 成小时 + 分钟 
                // 小时为0时不显示 只显示分钟       
                $report['echart_data'] = [intval($report['wake_time']), intval($report['light_sleep_time']), intval($report['deep_sleep_time'])];
                $report['full_sleep_time'] = getHourAndMinute($report['full_sleep_time']); //睡眠总时长
                $report['wake_time'] = getHourAndMinute($report['wake_time']); //清醒清醒时长
                $report['light_sleep_time'] = getHourAndMinute($report['light_sleep_time']); //浅睡
                $report['deep_sleep_time'] = getHourAndMinute($report['deep_sleep_time']); //深睡
                $report['full_leave_bed_times'] = getHourAndMinute($report['full_leave_bed_times']); //离床时长
                $report['incubation'] = getHourAndMinute($report['incubation']); //潜伏期
                // string转number
                $report['full_awake_ratio'] =  intval($report['full_awake_ratio']);
                $report['full_light_sleep_ratio'] =  intval($report['full_light_sleep_ratio']);
                $report['full_deep_sleep_ratio'] =  intval($report['full_deep_sleep_ratio']);

                if ($report['breath_data']) {
                    $report['breath_data'] = json_decode($report['breath_data'], true);
                    // 得到最大和最小的数据
                    $report['max_breath_rate'] = max($report['breath_data']);
                    // 过滤数组中的0的值
                    $report['min_breath_rate'] = min(array_filter($report['breath_data']));
                    // 数组倒序
                    $report['breath_data'] = array_reverse($report['breath_data']);
                    $report['avg_breath_rate'] = round(array_sum($report['breath_data']) / count($report['breath_data']), 0);
                }
                if ($report['breath_times']) {
                    $report['breath_times'] = json_decode($report['breath_times'], true);
                    // 数组倒序
                    $report['breath_times'] = array_reverse($report['breath_times']);
                }
                if ($report['heart_data']) {
                    $report['heart_data'] = json_decode($report['heart_data'], true);
                    // 得到最大和最小的数据
                    $report['max_heart_rate'] = max($report['heart_data']);
                    $report['min_heart_rate'] = min(array_filter($report['heart_data']));
                    // 数组倒序
                    $report['heart_data'] = array_reverse($report['heart_data']);
                    $report['avg_heart_rate'] = round(array_sum($report['heart_data']) / count($report['heart_data']), 0);
                }
                if ($report['heart_times']) {
                    $report['heart_times'] = json_decode($report['heart_times'], true);
                    // 数组倒序
                    $report['heart_times'] = array_reverse($report['heart_times']);
                }
                // 判断心率是否正常，匹配不同的解读  60~100次/分钟
                $report['heart_read'] = '睡眠期间您的平均心率正常,请继续保持健康的睡眠！';
                $report['heart_status'] = 1;
                if ($report['avg_heart_rate'] < 60) {
                    $report['heart_read'] = '睡眠期间您的平均心率过低，您需要加强睡眠质量！';
                    $report['heart_status'] = 2;
                } elseif ($report['avg_heart_rate'] > 100) {
                    $report['heart_read'] = '睡眠期间您的平均心率过高，您需要加强睡眠质量！';
                    $report['heart_status'] = 2;
                }
                // 判断呼吸率是否正常，匹配不同的解读  12~20次/分钟
                $report['breath_status'] = 1;
                $report['breath_read'] = '睡眠期间您的平均呼吸率正常,请继续保持健康的睡眠！';
                if ($report['avg_breath_rate'] < 12) {
                    $report['breath_read'] = '睡眠期间您的平均呼吸率过低，您需要加强睡眠质量！';
                    $report['breath_status'] = 2;
                } elseif ($report['avg_breath_rate'] > 20) {
                    $report['breath_read'] = '睡眠期间您的平均呼吸率过高，您需要加强睡眠质量！';
                    $report['breath_status'] = 2;
                }
                
                if ($report['stages']) {
                    $report['stages'] = json_decode($report['stages'], true);
                    foreach ($report['stages'] as $key => $value) {
                        $report['stages'][$key]['start'] = date('H', $value['start']) +  round(date('i', $value['start']) / 60, 1);
                        $report['stages'][$key]['end'] = date('H', $value['end']) +  round(date('i', $value['end']) / 60, 1);
                    }
                }
            }
            unset($report);
            return json(['code' => 200, 'msg' => 'success', 'data' => $reportList]);
        } else {
            return json(['code' => 400, 'msg' => '没有最新数据']);
        }
    }
}
