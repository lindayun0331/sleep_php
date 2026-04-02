<?php

namespace app\library;

/**
 * [使用铁锤钉钉接口2.0]
 * use app\library\DingTalk;
 * 
 * $dingtalk = DingTalk::get(['userid'=>$userinfo['dingtalk']['userid']]);
 **/
class DingTalk
{
  /**
   * 获取企业Token
   * $corpid	企业CorpID
   * $corpsecret	企业CorpSecret
   */
  public static function getAccessToken()
  {

    $url = "https://oapi.dingtalk.com/gettoken?appkey=dingod2wri3thwlifrq2&appsecret=dOtXaABLujeGvhbama_aI1Z7hHwddP2DyS0iKVup6bt4o10zQnRUoJcTlfbc3P9n";
    $content = json_decode(file_get_contents($url), true);
    return $content['access_token'];
  }

  /**
   * 通过code免登获取用户身份信息
   * $corpid	企业CorpID
   * $corpsecret	企业CorpSecret
   */
  public static function getuserinfo($data)
  {
    $token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/getuserinfo?access_token=" . $token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }


  /** 部门管理 **/
  /**
   * 获取子部门ID列表
   * $access_token	企业Token
   * $id	父部门id
   */
  public static function department($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/listsub?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }

  /**
   * 获取子部门列表
   * $access_token	企业Token
   * $id	父部门id
   */
  public static function listsubid($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/listsubid?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 获取部门详情
   * $access_token	企业Token
   * $id	部门id
   */
  public static function getDepartment($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/get?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 创建部门
   * $access_token	企业Token
   * $data	部门信息
   */
  public static function createDepartment($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/create?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 更新部门
   * $access_token	企业Token
   * $data	部门信息
   * 待研究!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
   */
  public static function updataDepartment($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/update?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 删除部门
   * $access_token	企业Token
   * $id	部门ID
   */
  public static function deleteDepartment($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/delete?access_token=" . $access_token . "&id=" . $id;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 查询部门的所有上级父部门路径
   * $access_token	企业Token
   * $id	希望查询的部门的id，包含查询的部门本身
   */
  public static function listparentbydept($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/listparentbydept?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 查询指定员工的所有上级父部门路径
   * $access_token	企业Token
   * $uid	希望查询的员工的id
   * 未完成!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
   */
  public static function listparentbyuser($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/department/listparentbyuser?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }




  /** 用户管理接口 **/

  /**
   * 获取企业员工人数
   * $access_token	企业Token
   * $onlyActive	0：包含未激活钉钉的人员数量	1：不包含未激活钉钉的人员数量
   */
  public static function get_org_user_count($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/user/count?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }

  /**
   * 获取未登录钉钉的员工列表
   * $access_token	企业Token
   * $onlyActive	0：包含未激活钉钉的人员数量	1：不包含未激活钉钉的人员数量
   */
  public static function get_inactive_user($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/inactive/user/v2/get?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }


  /**
   * 获取员工详情
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param String $userid 员工唯一标识ID
   * @return array 返回类型
   */
  public static function get($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/get?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 创建员工
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param Array $data 员工信息
   * @return array 返回类型
   */
  public static function userCreate($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/create?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 更新员工信息
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param Array $data 员工信息
   * @return array 返回类型
   */
  public static function userUpdate($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/update?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 删除员工
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param String $userid	员工唯一标识ID
   * @return array 返回类型
   */
  public static function userDelete($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/delete?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  // 	/**
  // 	 * 批量删除员工
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data	员工UserID列表，列表长度在1~20之间
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function batchDelete($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/user/batchdelete?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  /**
   * 获取部门员工userid列表（推荐使用）
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param String $deptId 部门id
   * @return array 返回类型
   */
  public static function getDeptMember($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/user/listid?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 获取部门员工基础信息
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param String $department_id 部门id
   * @return array 返回类型
   */
  public static function simplelist($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/user/listsimple?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 获取部门员工（详情）
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param String $department_id 部门id
   * @return array 返回类型
   */
  public static function userlist($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/list?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 获取管理员列表
   * $access_token	企业Token
   */
  public static function listadmin()
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/user/listadmin?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }
  /**
   * 查询管理员是否具备管理某个应用的权限
   * $access_token	企业Token
   * $appId	微应用id
   * $userId	员工唯一标识ID
   * 未测试!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
   */
  public static function canAccessMicroapp($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/user/can_access_microapp?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }

  /**
   * 获取管理员通讯录权限范围
   * $access_token	企业Token
   * $appId	微应用id
   * $userId	员工唯一标识ID
   * 未测试!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
   */
  public static function get_admin_scope($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/user/get_admin_scope?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }


  /**
   * 获取管理员通讯录权限范围
   * $access_token	企业Token
   * $appId	微应用id
   * $userId	员工唯一标识ID
   * 未测试!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
   */
  public static function getbymobile($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/v2/user/getbymobile?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }


  /**
   * 根据unionid获取userid
   * $access_token	企业Token
   * $unionid	 员工在当前钉钉开放平台账号范围内的唯一标识
   */
  public static function getUseridByUnionid($data)
  {
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/user/getbyunionid?access_token=" . $access_token;
    $response = posturl($url, $data);
    $result = json_decode($response, true);
    if ($result['errcode'] === 0) {
      return $result['result'];
    } else {
      return $result['errmsg'];
    }
  }


  /**
   * 发送工作通知消息
   *
   * @access public
   * @param String $access_token 调用接口凭证
   * @param String $agent_id 微应用id
   * @param String $userid_type 接收者类型（已经废弃）
   * @param Array $userid_list 接收者id列表
   * @param String $type 通知类型
   * @param Array $data 通知信息
   * @return string 返回通知消息id
   */
  public static function asyncSend($agent_id, $userid_list, $msgbody)
  {

    $msg['agent_id'] = $agent_id;
    $msg['userid_list'] = $userid_list;
    $access_token = self::getAccessToken();
    $url = "https://oapi.dingtalk.com/topapi/message/corpconversation/asyncsend_v2?access_token=" . $access_token;
    $msg['msg'] = $msgbody;
    $response = posturl($url, $msg);
  }


  public static function todo($unionId, $operatorId, $msgbody)
  {
    $access_token = self::getAccessToken();
    $url = "https://api.dingtalk.com/v1.0/todo/users/" . $unionId . "/tasks?operatorId=" . $operatorId;
    $data  = json_encode($msgbody);
    $headerArray = array("Content-type:application/json;", "x-acs-dingtalk-access-token:" . $access_token);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headerArray);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($curl);
    curl_close($curl);
  }


  // 	/** 角色管理 **/

  // 	/**
  // 	 * 获取企业角色列表
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 分页信息 可选
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function roleList($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/list?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取企业中角色下的员工列表
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function roleSimpleList($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/simplelist?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 批量为员工增加角色信息
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 * 待测试！！！！！！！！！！！！！！！！！！！！！
  // 	 */
  // 	public static function addRolesForemps($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/addrolesforemps?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 批量删除员工角色信息
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 * 待测试！！！！！！！！！！！！！！！！！！！！！
  // 	 */
  // 	public static function removeRolesForemps($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/removerolesforemps?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 创建角色
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function addRole($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/role/add_role?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 更新角色信息
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 * 待测试！！！！！！！！！！！！！！！！！！！！！
  // 	 */
  // 	public static function updateRole($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/role/update_role?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 删除角色信息
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function deleteRole($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/deleterole?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 创建角色组
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function addRoleGroup($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/role/add_role_group?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取角色组信息
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getRoleGroup($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/getrolegroup?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取角色详情
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getRole($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/role/getrole?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}

  // 	/* 考勤 */

  // 	/**
  // 	 * 企业考勤排班详情
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function listSchedule($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/attendance/listschedule?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 企业考勤组详情
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Number $offset 偏移位置
  // 	 * @param Number $size 分页大小 最大10
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getSimpleGroups($offset = 0, $size = 10){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/attendance/getsimplegroups?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取打卡详情
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function listRecord($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/attendance/listRecord?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取打卡结果
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @param Long $offset 第一次传0，如果还有多余数据，下次传之前的offset加上limit的值
  // 	 * @param Long $limit 表示数据条数，最大不能超过50条
  // 	 * @return array 返回类型
  // 	 * 有疑问?????
  // 	 */
  // 	public static function getRecord($data, $offset = 0, $limit = 50){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/attendance/list?access_token=".$access_token;
  // 		//$data['offset'] = $offset;
  // 		//$data['limit'] = $limit;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取请假时长
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getleaveapproveduration($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/attendance/getleaveapproveduration?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取用户考勤组
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getUserGroup($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/attendance/getusergroup?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}

  // 	/* 签到 */


  // 	/**
  // 	 * 获取部门用户签到记录
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件 起止时间要精确到毫秒
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function record($department_id, $start_time, $end_time, $offset=0, $size=100, $order='asc'){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/checkin/record?access_token=".$access_token."&department_id=".$department_id."&start_time=".$start_time."&end_time=".$end_time."&offset=".$offset."&size=".$size."&order=".$order;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 获取用户签到记录
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件 起止时间要精确到毫秒
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getCheckin($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/checkin/record/get?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}

  // 	/* 审批 */


  // 	/**
  // 	 * 发起审批实例
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件 起止时间要精确到毫秒
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function createProce($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/processinstance/create?access_token=".$access_token;
  // 		$data = urldecode(json_encode($data,JSON_UNESCAPED_SLASHES));
  // 		// returtoken;
  // 		$response= posturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result;
  // 	}
  // 	/**
  // 	 * 批量获取审批实例
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function listProce($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/processinstance/list?access_token=".$access_token;
  // 		$data = urldecode(json_encode($data));
  // 		// re;
  // 		$response = poturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result;
  // 	}
  // 	/**
  // 	 * 批量获取审批实例id
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function listProceIds($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/processinstance/listids?access_token=".$access_token;
  // 		$data = urldecode(json_encode($data));
  // 		// re;
  // 		$response = poturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result['result'];
  // 	}
  // 	/**
  // 	 * 获取单个审批实例
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getProce($process_instance_id){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/processinstance/get?access_token=".$access_token;
  // 		$data['process_instance_id'] = $process_instance_id;
  // 		$data = json_encode($data);
  // 		$response = posturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result['process_instance'];
  // 	}
  // 	/**
  // 	 * 获取用户可见的审批模板
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function listByUserId($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/process/listbyuserid?access_token=".$access_token;
  // 		$data = urldecode(json_encode($data));
  // 		// re;
  // 		$response = poturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result;
  // 	}
  // 	/**
  // 	 * 获取用户待审批数量
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getTodoNum($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/process/gettodonum?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // /**
  // 	 * 查询智能人事接口
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getIntelligentPersonnel($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/smartwork/hrm/employee/list?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 发送工作通知消息
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param String $agent_id 微应用id
  // 	 * @param String $userid_type 接收者类型（已经废弃）
  // 	 * @param Array $userid_list 接收者id列表
  // 	 * @param String $type 通知类型
  // 	 * @param Array $data 通知信息
  // 	 * @return string 返回通知消息id
  // 	 */
  // 	public static function asyncSend($agent_id,$userid_list,$msgtype,$data){
  // 		$msg['agent_id'] = $agent_id;
  // 		//$msg[$userid_type] = $userid_list;
  // 		$msg['userid_list'] = $userid_list;
  // 		$msg['msg'] = array(
  // 			'msgtype' => $msgtype,
  // 			$msgtype => $data,
  // 		);
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/message/corpconversation/asyncsend_v2?access_token=".$access_token;
  // 		$msg = uson_encode($msg));		$response = posturl($url, $msg);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result['task_id'];
  // 	}
  // 	/**
  // 	 * 查询工作通知消息的发送进度
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getSendProgress($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/message/corpconversation/getsendprogress?access_token=".$access_token;
  // 		$data = json_encode($data);
  // 		$response = posturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result['progress'];
  // 	}
  // 	/**
  // 	 * 查询工作通知消息的发送结果
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @param Array $data 请求条件
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getSendResult($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/topapi/message/corpconversation/getsendresult?access_token=".$access_token;
  // 		$data = json_encode($data);
  // 		$response = posturl($url, $data);
  // 		$result = @json_decode($response['content'], true);
  // 		return $result['send_result'];
  // 	}

  // 	/* 免登授权 */

  // 	/**
  // 	 * 获取jsapi_ticket
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getJsapiTicket(){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/get_jsapi_ticket?type=jsapi&access_token=".$access_token;
  // 		$response = file_get_contents($url);
  // 		$result = @json_decode($response['content'], true);
  //         return $result["ticket"];
  // 	}
  // 	/**
  // 	 * 获取jsapi_ticket
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getUserInfo($code){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/user/getuserinfo?access_token=".$access_token."&code=".$code;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/*
  // 	 * 生成用于获取ticket的签名
  // 	 *$nonceStr用于签名的随机字符串
  // 	 *$url当前页面的签名url
  // 	*/
  // 	public static function sign($nonceStr, $timeStamp, $url){
  // 	$ticket = $this->getJsapiTicket();
  //     $plain = 'jsapi_ticket=' . $ticket .'&noncestr=' . $nonceStr .'&timestamp=' . $timeStamp .'&url=' . $url;
  //     return sha1($plain);
  // 	}
  // 	/**
  // 	 * 注册业务事件回调接口
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function registerCallBack($data){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/call_back/register_call_back?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * 查询事件回调接口
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function getCallBack(){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/call_back/get_call_back?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}
  // 	/**
  // 	 * shanhu事件回调接口
  // 	 *
  // 	 * @access public
  // 	 * @param String $access_token 调用接口凭证
  // 	 * @return array 返回类型
  // 	 */
  // 	public static function deleteCallBack(){
  // 		$access_token = self::getAccessToken();
  // 		$url = "https://oapi.dingtalk.com/call_back/delete_call_back?access_token=".$access_token;
  // 		$response = posturl($url, $data);
  // 		$result = json_decode($response, true);
  // 		if($result['errcode']===0){
  // 		    return $result['result'];
  // 		}else{
  // 		     return $result['errmsg'];
  // 		}
  // 	}



  // 	/**
  //      * 获取会议室列表
  //      *
  //      * $data = array(
  //             "cursor" => "0",
  //             "size" => "20",
  //         ); 
  //      */
  //     public static function getMeetinglist(){
  //         $access_token = self::getAccessToken();
  //         $url = "https://oapi.dingtalk.com/smartdevice/meetingroom/list?access_token=".$access_token;
  //         $response = file_get_contents($url);
  //         $result = @json_decode($response['content'], true);
  //         return $result;
  //     }

  /**
   * 获取参会⼈列表
   *
   * $data = array(
            "cursor" => "0",
            "size" => "20",
            "bookid" => "abc",
        ); 

   */

  //  public static function getMeetinglist($id){
  //     $access_token = self::getAccessToken();
  //     $url = "https://oapi.dingtalk.com/smartdevice/meetingroom/participant/list?access_token=".$access_token."&id=".$id;
  //     $response = file_get_contents($url);
  //     $result = @json_decode($response['content'], true);
  //     return $result;
  // }

}
