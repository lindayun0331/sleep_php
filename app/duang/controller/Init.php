<?php

namespace app\duang\controller;

use Duang\Http\Request;

class Init
{
    public function Relationship(Request $request)
    {
        // $_REQ = $request->post(); //获取post请求参数
        $_REQ = $request->post();
        if (empty($_REQ['uversion']) || empty($_REQ['gversion'])) {
            return json(['code' => 001, 'msg' => 'err参数缺失123', 'canshu' => $_REQ]);
        }
        $session = $request->session();
        $userinfo = json_decode($session->get('userinfo'), true); //获取该用户的session信息
        $relationship = pdo_get("relationship", "*", ['uid' => $userinfo['uid']]);
        //当数据库版本号比客户端版本号大的时候才更新信息
        if ($relationship['uversion'] > $_REQ['uversion'] || $relationship['gversion'] > $_REQ['gversion']) {
            $content = [];
            //获取用户分组列表信息
            $content['subuserlist'] = pdo_getall("subuser", ['subid', 'subname', 'userlist', 'description'], ['subid' => json_decode($relationship['subuserlist'], true)]);
            //获取群组分组列表关键字段
            $content['subgrouplist'] = pdo_getall("subgroup", ['subgid', 'subgname', 'grouplist', 'description'], ['subgid' => json_decode($relationship['subgrouplist'], true)]);
            //根据群组分组信息获取群组列表
            $grouplist = [];
            foreach (array_column($content['subgrouplist'],'grouplist') as $key => $value) {
                $grouplist += empty($value)?[]:json_decode($value,true);
            }
            // 获取群组列表
            $content['grouplist'] = array_column(pdo_getall("group", ['gid', 'gname', 'guserlist', 'description', 'robot', 'tag','circleUrl'], ['gid' => $grouplist]),null,'gid');
            
            //获取用户列表的关键字段
            //这里进行合并subuser  还有合并grouplise的中间的userlist
            //根据list进行数据库查询全部有关于这个人的好友信息并存入userlist
            $subuserlist = [];
            foreach (array_column($content['subuserlist'],'userlist') as $key => $value) {
                $subuserlist += empty($value)?[]:json_decode($value,true);
            }
            $guserlist =[];
            foreach (array_column($content['grouplist'],'guserlist') as $key => $value) {
                $guserlist += empty($value)?[]:json_decode($value,true);
            }
            $UserIdList = array_merge($subuserlist,$guserlist);
            $content['userlist'] = array_column(pdo_getall("user", ['uid', 'name', 'username', 'mobile', 'job_num', 'job_title', 'email', 'work_place', 'coin', 'integral', 'extenion','circleUrl'], ['uid' => $UserIdList]),null,'uid');
            return json(['code' => 003, 'msg' => 'ok', 'content' => $content]);
        } else {
            return json(['code' => 003, 'msg' => 'ok', 'content' => '']);
        }
    }


    public function Modules(Request $request)
    {
        $_REQ = $request->post();
        if (empty($_REQ['mversion'])) {
            return json(['code' => 001, 'msg' => 'err参数缺失123', 'canshu' => $_REQ]);
        }
        
        $session = $request->session();
        $userinfo = json_decode($session->get('userinfo'), true); //获取该用户的session信息
        $power = pdo_get("power", "*", ['powid' => $userinfo['powid']]);
        //当数据库版本号比客户端版本号大的时候才更新信息
        if ($power['mversion'] > $_REQ['mversion']) {
            $content = [];
            // //获取分组列表信息
            $content['modulelist'] = array_column(pdo_getall("modules", ['name','type','title','version','description','author','url','tag','Platform_type','mainfun','logo','moduleid'], ['moduleid' => json_decode($power['modulelist'], true)]),null,'moduleid');
            return json(['code' => 003, 'msg' => 'ok', 'content' => $content]);
        } else {
            return json(['code' => 003, 'msg' => 'ok', 'content' => '']);
        }
    }

    public function Tags(Request $request)
    {
        $_REQ = $request->post();
        $session = $request->session();
        $userinfo = json_decode($session->get('userinfo'), true); //获取该用户的session信息
        
            $content = [];
            //获取标签信息
            // $content['taglist'] = array_column(pdo_getall("tag", ['tag','type','method','introduce']),null,'tag');
            $tags = pdo_getall("tag", ['tag','type','method','introduce']);
            $module = ['label'=>'应用中心','options'=>[]];
            $document = ['label'=>'文件管理','options'=>[]];
            foreach ($tags as $key => $value) {
                switch ($value['type'])
                {
                case '1':
                    $module['options'][] = ['label'=>$value['introduce'],'value'=>$value];
                    break;
                case '2':
                    $document['options'][] = ['label'=>$value['introduce'],'value'=>$value];
                    break;
                }
            }
            $content['taglist'] = [$module,$document];
            return json(['code' => 003, 'msg' => 'ok', 'content' => $content]);
       
    }

}

