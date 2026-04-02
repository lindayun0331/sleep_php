<?php
namespace app\library;

class WeChat{
// 	/**
// 	/**
// 	 * 获取企业Token
// 	 * $corpid	企业CorpID
// 	 * $corpsecret	企业CorpSecret
// 	 */
	public static function getAccessToken() {
// 		$url = "https://oapi.dingtalk.com/gettoken?appkey=dingmzqivienjrbmxfcj&appsecret=JuLBwMveakBG9_V80X6cvHH45TPoqKpw3C4tllBkPOy08oM-TNgTasyzrM_o0rZF";
		$url = "https://qyapi.weixin.qq.com/cgi-bin/gettoken?corpid=ww8c72f2ca3cc90f7a&corpsecret=6dFebjljHVFHP9vLM66SgJC33_DaezAUo0T0cGbDEoA";
		$content = json_decode(file_get_contents($url),true);
		
		return $content['access_token'];
	}
	
		/**
	 * 通过code免登获取用户身份信息
	 * $corpid	企业CorpID
	 * $corpsecret	企业CorpSecret
	 */
	public static function getuserinfo($data) {
		$token = self::getAccessToken();
// 		需要授权后获取code
		$url = "https://qyapi.weixin.qq.com/cgi-bin/user/getuserinfo?access_token=".$token."&code=".$data;
		$content = json_decode(file_get_contents($url),true);
		return $content;
	}
	/**
	 * 创建成员
	 * $access_token	企业Token
	 */
	public static function get_jsapi_ticket($session) {
	    $wx_jsapi_ticket = $session->get('wx_jsapi_ticket');
	    if(!empty($wx_jsapi_ticket)){
    	    if((time() - $wx_jsapi_ticket['timestmp'])>=$wx_jsapi_ticket['expires_in']){
    	        $token = self::getAccessToken();
        		$url = "https://qyapi.weixin.qq.com/cgi-bin/get_jsapi_ticket?access_token=".$token;
        		$content = json_decode(file_get_contents($url),true);
        		$content['timestmp'] =time();
        		$session->set('wx_jsapi_ticket', $content); 
        		return $content['ticket'];
    	    }else{
    	        return $wx_jsapi_ticket['ticket'];
    	    }
	    }else{
	        $token = self::getAccessToken();
    		$url = "https://qyapi.weixin.qq.com/cgi-bin/get_jsapi_ticket?access_token=".$token;
    		$content = json_decode(file_get_contents($url),true);
    		$content['timestmp'] =time();
    		$session->set('wx_jsapi_ticket', $content); 
    		return $content['ticket'];
	    }
  
	}

    /**
	 * 获取应用凭证
	 */
	public static function get_ext_jsapi_ticket() {
		$token = self::getAccessToken();
// 		需要授权后获取code
		$url = "https://qyapi.weixin.qq.com/cgi-bin/ticket/get?access_token=".$token."&type=agent_config";
		$content = json_decode(file_get_contents($url),true);
		return $content['ticket'];
	}
	
	/** 成员管理 **/
	/**
	 * 创建成员
	 * $access_token	企业Token
	 */
	public static function createUser($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/user/create?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}
		/**
	 * 读取客户
	 * $access_token	企业Token
	 */
	public static function getExternalUser($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/externalcontact/get?access_token=".$access_token."&external_userid=".$data;
    	$content = json_decode(file_get_contents($url),true);
    	return $content;
	}

  		/**
	 * 读取指定人员客户列表
	 * $access_token	企业Token
	 */
	public static function getExternalUserList($data){
		$access_token = self::getAccessToken();
      $url = "https://qyapi.weixin.qq.com/cgi-bin/externalcontact/list?access_token=".$access_token."&userid=".$data;
    	$content = json_decode(file_get_contents($url),true);
    	return $content;
	}


  
	/**
	 * 读取成员
	 * $access_token	企业Token
	 */
	public static function getUser($data){
		$access_token = self::getAccessToken();
    // https://qyapi.weixin.qq.com/cgi-bin/user/get?access_token=ACCESS_TOKEN&userid=USERID
        $url = "https://qyapi.weixin.qq.com/cgi-bin/user/get?access_token=".$access_token."&userid=".$data;
    	$content = json_decode(file_get_contents($url),true);
    	return $content;
	}
	
	/**
	 * 更新成员
	 * $access_token	企业Token
	 */
	public static function updateUser($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/user/update?access_token=".$access_token."&userid=".$data;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}

  /**
	 * 删除成员
	 * $access_token	企业Token
	 */
	public static function deleteUser($data){
		$access_token = self::getAccessToken();
    // https://qyapi.weixin.qq.com/cgi-bin/user/get?access_token=ACCESS_TOKEN&userid=USERID
        $url = "https://qyapi.weixin.qq.com/cgi-bin/user/delete?access_token=".$access_token."&userid=".$data;
        $content = json_decode($url,true);
    	return $content;
	}

   /**
	 * 获取部门成员
	 * $access_token	企业Token
	 */
	public static function simplelist($data){
		$access_token = self::getAccessToken();
    // https://qyapi.weixin.qq.com/cgi-bin/user/simplelist?access_token=ACCESS_TOKEN&department_id=DEPARTMENT_ID&fetch_child=FETCH_CHILD
        $url = "https://qyapi.weixin.qq.com/cgi-bin/user/simplelist?access_token=".$access_token."&department_id=".$data."&fetch_child=".$data;
		$result = json_decode( $url, true);
		return $result;

	}

    /**
	 * 获取部门成员详情
	 * $access_token	企业Token
	 */
	public static function userList($data){
		$access_token = self::getAccessToken();
// 		https://qyapi.weixin.qq.com/cgi-bin/user/list?access_token=ACCESS_TOKEN&department_id=DEPARTMENT_ID&fetch_child=FETCH_CHILD
        $url = "https://qyapi.weixin.qq.com/cgi-bin/user/list?access_token=".$access_token."&department_id=".$data."&fetch_child=".$data;
    	$result = json_decode( $url, true);
		return $result;
	}

// 部门管理
   /**
	 * 创建部门
	 * $access_token	企业Token
	 */
	public static function createDepartment($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/department/create?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}

   /**
	 * 更新部门
	 * $access_token	企业Token
	 */
	public static function updateDepartment($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/department/update?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}

/**
	 * 删除部门
	 * $access_token	企业Token
	 */
	public static function deleteDepartment($data){
		$access_token = self::getAccessToken();
    // https://qyapi.weixin.qq.com/cgi-bin/department/delete?access_token=ACCESS_TOKEN&id=ID
        $url = "https://qyapi.weixin.qq.com/cgi-bin/department/delete?access_token=".$access_token."&id=".$data;
		$result = json_decode($url, true);
		return $result;
	}


  
/**
	 * 获取部门列表
	 * $access_token	企业Token
	 */
	public static function listDepartment($data){
		$access_token = self::getAccessToken();
    // https://qyapi.weixin.qq.com/cgi-bin/department/list?access_token=ACCESS_TOKEN&id=ID
        $url = "https://qyapi.weixin.qq.com/cgi-bin/department/list?access_token=".$access_token."&id=".$data;;
        $result = json_decode($url, true);
		return $result;
	}



  // OA

  /**
	 * 获取审批模板详情
	 * $access_token	企业Token
	 */
	public static function gettemplatedetail($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/oa/gettemplatedetail?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}

  /**
	 * 提交审批申请
	 * $access_token	企业Token
	 */
	public static function applyevent($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/oa/applyevent?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}

  /**
	 * 审批申请状态变化回调通知 设置接收事件服务器
	 * $access_token	企业Token
	 */

  /**
	 * 获取审批申请详情
	 * $access_token	企业Token
	 */
	public static function getapprovaldetail($data){
		$access_token = self::getAccessToken();
    $url = "https://qyapi.weixin.qq.com/cgi-bin/oa/getapprovaldetail?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
		if($result['errcode']===0){
		    return $result['result'];
		}else{
		     return $result['errmsg'];
		}
	}
	   /**
	 * 更新部门
	 * $access_token	企业Token
	 */
	public static function mark_tag($data){
		$access_token = self::getAccessToken();
        $url = "https://qyapi.weixin.qq.com/cgi-bin/externalcontact/mark_tag?access_token=".$access_token;
		$response = posturl($url, $data);
		$result = json_decode($response, true);
    
		if($result['errcode']===0){
		    return $result;
		}else{
		     return $result['errmsg'];
		}
	}

}