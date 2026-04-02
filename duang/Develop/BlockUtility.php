<?php
namespace Duang\Develop;
class BlockUtility {
private static function findlogic($package,$logic,$block){
    $dir = IA_ROOT . '/Develop/'.$block.'/inc/'.$package.'/';//划重点$this->modulename是在基类里面的这个时候就体现了先从基类设置变量然后继承同一基类的可以获取基类中的变量
    $file = $dir . $logic . '.logic.php';//拼接访问的具体方法的路径这里划重点上面通过判断手机pc的方式将程序区分开了，之后我们要通过这个去区分不同前端接口过来的数据，这块可以把每个平台的接口封装成一个包放在run中，需要什么凭条就放什么包
    return $file;
}

public static function createModule($package,$logic,$block,$action,$request) {
    $pack = (object)[];
    $file = IA_ROOT . "/Develop/{$block}/main.php";//直接引入对应模块下的site（目的是加载该模块也就是这个类）
    if(is_file($file)){
        require_once $file;
        $pack->__callfile = 1;//存在main文件
        $classname = $block."Module";
        $logicname= "Logic".$logic;
        if(class_exists($classname)){
            $pack = new $classname($request,$logic,$block,$action);//实例化模块父类
        }
        if(is_callable([$pack,$logicname])){//确定模块父类中是否有请求参数logic的方法
            //父类中方法存在
            $pack->__callfile = 3;//在父类中的方法
            return $pack;
        }else{
            $logicPath = self::findlogic($package,$logic,$block);
            if(is_file($logicPath)){
                require_once($logicPath);
                if(class_exists($logic)){
                    $pack = new $logic($request,$logic,$block,$action);//实例化模块父类
                    if(is_callable([$pack,$action])){//确定模块子类中是否有请求参数logic的方法
                        $pack->__callfile = 4;//存在分离文件
                        return $pack;
                    }
                }else{
                    $pack->__define = $logicPath;
                    $pack->__callfile = 6;//存在分离文件但不是类
                    return $pack;
                }
            }else{
                $pack->__callfile = 5;//不存在分离文件
            }
        }
    }else{
        $pack->__callfile = 2;//不存在main文件
    }
}

}