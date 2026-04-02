<?php
require_once __DIR__ . '/vendor/autoload.php';
define('IA_ROOT', __DIR__);    //定义文件根目录
$_GLB = $_REQ = []; //定义全局变量
// 自定义加载类，缺啥类自行去加载和获取
//命名空间需要和类所在物理路径高度一致
spl_autoload_register(function ($class) {
    $file = explode("\\", $class);
    if ($file[0] == 'Duang') {
        $file[0] = IA_ROOT . '/duang';
    }
    $path = '';
    foreach ($file as $key => $value) {
        if (($key + 1) == count($file)) {
            $path .= $value . '.php';
        } else {
            $path .= $value . '/';
        }
    }
    if (is_file($path)) {
        require_once($path);
    }
});


use Workerman\Worker;
use Workerman\Protocols\Http;
use Workerman\Connection\TcpConnection;
use Workerman\Connection\AsyncTcpConnection;
use Duang\App;
use Duang\Config;
use Duang\Route;
use Duang\Middleware;
use Dotenv\Dotenv;
use Duang\Http\Request;
use Duang\bootstrap\Log;
use Duang\bootstrap\Container;
use process\Signal\SignalClient;
/*
本段负责加载env配置项
1.method_exists()检查类方法是否存在
2.Dotenv  环境变量加载工具php dotenv 能自动加载从 .env 到 getenv()
3.Dotenv::createUnsafeImmutable(base_path())->load();加载env是非线程安全的因此可以直接使用getenv()和putenv()操作
4.Dotenv::createMutable(base_path())->load();加载env是线程安全的因此不能用用上述内容
5.base_path()  帮助类中的基础路径获取  其中帮助类helpers是在composer.json中设置的，在autoload.php中自动引用进来
*/

if (method_exists('Dotenv\Dotenv', 'createUnsafeImmutable')) {
    Dotenv::createUnsafeImmutable(base_path())->load();
} else {
    Dotenv::createMutable(base_path())->load();
}

/**
 * 本段负责读取http的Duang的配置信息
 * 1.Config::load() 这个是config.php中的方法用于加载配置文件的方法
 * 2.config_path()  方法类中用来定义配置项存放路径的方法
 * 3.$config = config('server');  读取启动httpserver的配置信息
 * 注意所有的config方法根据传入的参数不同直接进行参数获取
 */
Config::load(config_path(), ['route', 'container']);


//通过加载配置项中的进程设置项吧除了http的进程之外的全部进程加载起来
foreach (config('process', []) as $process_name => $config) {
    $worker = new Worker($config['listen'] ?? null, $config['context'] ?? []);
    $property_map = [
        'count',
        'user',
        'group',
        'reloadable',
        'reusePort',
        'transport',
        'protocol',
    ];
    $worker->name = $process_name;
    foreach ($property_map as $property) {
        if (isset($config[$property])) {
            $worker->$property = $config[$property];
        }
    }
    //上面和http一致
    $worker->onWorkerStart = function ($worker) use ($config) {
        // 加载全局方法
        foreach (config('autoload.files', []) as $file) {
            include_once $file;
        }
        //加载配置文件
        Dotenv::createMutable(base_path())->load();
        Config::reload(config_path(), ['route']);
        //引入核心类
        $bootstrap = $config['bootstrap'] ?? config('bootstrap', []);
        if (!in_array(Duang\bootstrap\Log::class, $bootstrap)) {
            $bootstrap[] = Duang\bootstrap\Log::class;
        }
        //将核心类注入本进程并启动
        foreach ($bootstrap as $class_name) {
            /** @var \duang\Bootstrap $class_name */
            $class_name::start($worker);
        }
        //https://wenda.workerman.net/question/5607
        foreach ($config['services'] ?? [] as $server) {
            if (!class_exists($server['handler'])) {
                echo "process error: class {$config['handler']} not exists\r\n";
                continue;
            }
            $listen = new Worker($server['listen'] ?? null, $server['context'] ?? []);
            if (isset($server['listen'])) {
                echo "listen: {$server['listen']}\n";
            }
            $class = Container::make($server['handler'], $server['constructor'] ?? []);
            worker_bind($listen, $class);
            $listen->listen();
        }

        if (isset($config['handler'])) {
            if (!class_exists($config['handler'])) {
                echo "process error: class {$config['handler']} not exists\r\n";
                return;
            }

            $class = Container::make($config['handler'], $config['constructor'] ?? []);
            worker_bind($worker, $class);
        }
    };
}

//上面的其他进程已经加载完毕下面开始加载http进程
// 获取server启动配置
$config = config('server');
/**
 * 本段根据配置文件设置时区
 */
if ($timezone = config('app.default_timezone')) {
    date_default_timezone_set($timezone);
}
/**
 * 本段做主Worker::$onMasterReload  从worler类中获取到的方法用来执行重启回调
 * 1.function_exists()检测方法是否定义
 * 2.本段在重启Duang后直接对所有的php opcache进行了缓存清理opcache_invalidate($file, true)，是强制清理缓存
 */
Worker::$onMasterReload = function () {
    if (function_exists('opcache_get_status')) {
        if ($status = opcache_get_status()) {
            if (isset($status['scripts']) && $scripts = $status['scripts']) {
                foreach (array_keys($scripts) as $file) {
                    opcache_invalidate($file, true);
                }
            }
        }
    }
};
/**
 * 本段将配置加载到worker配置项
 * 1.Worker::$pidFile    存放执行时唯一进程pid文件的路径
 * 2.Worker::$stdoutFile  存放生产环境中输出错误和打印的路径
 * 3.TcpConnection::$defaultMaxPackageSize 存放tcp包存放目录
 */
Worker::$pidFile                      = $config['pid_file'];
Worker::$stdoutFile                   = $config['stdout_file'];
TcpConnection::$defaultMaxPackageSize = $config['max_package_size'] ?? 10 * 1024 * 1024;
/**
 * 本段做启动一个新的监听进程用来监听http请求
 */
$worker = new Worker($config['listen'], $config['context']);
$property_map = [
    'name',
    'count',
    'user',
    'group',
    'reusePort',
    'transport',
];
foreach ($property_map as $property) {
    // 循环上面数组进行配置项检查，如果已经设置过的配置项项则直接从配置项的数组中读取回来放给worker用
    if (isset($config[$property])) {
        $worker->$property = $config[$property];
    }
}
/**
 * 本段为Duang启动worker后的回调
 * 1.set_error_handler() 函数设置用户自定义的错误处理函数
 */
$worker->onWorkerStart = function ($worker) {
    set_error_handler(function ($level, $message, $file = '', $line = 0, $context = []) {
        if (error_reporting() & $level) {
            throw new ErrorException($message, 0, $level, $file, $line);
        }
    });
    //register_shutdown_function该函数是来注册一个会在PHP中止时执行的函数，此处定义了一个匿名函数，如果函数异常终止了在终止的开始时间之后的1s进行sleep频繁调用
    //https://www.jb51.net/article/129213.htm
    register_shutdown_function(function ($start_time) {
        if (time() - $start_time <= 1) {
            sleep(1);
        }
    }, time());
    //以下加载应用全局公用方法文件进来类似之前的common文件
    foreach (config('autoload.files', []) as $file) {
        include_once $file;
    }

    //睡眠后重新拉起加载env配置信息
    if (method_exists('Dotenv\Dotenv', 'createUnsafeMutable')) {
        Dotenv::createUnsafeMutable(base_path())->load();
    } else {
        Dotenv::createMutable(base_path())->load();
    }

    //此处通过config类库重新加载配置文件，并且可以通过传入过滤配置文件名将不需要的配置过滤掉后面的可以传入数组过滤
    //明白此处为什么要reload了。上面进行了进程启动和端口监听以后，在启动之后为了有其他的隐患或者禁止app目录下程序对程序config
    //信息进行获取或者是出去减小config数组的体积的考虑对数组进行reload操作，该操作先把$_config置空然后再次进行load
    Config::reload(config_path(), ['route', 'container']);
    //获取bootstrap目录下的全部文件并加载进来
    // config('bootstrap', []);

    foreach (config('bootstrap', []) as $class_name) {
        /** @var \Duang\Bootstrap $class_name */
        //Duang\bootstrap\下所有的类逐一启动(他们里面都用的start())并向其中注入已经正常实例化的$worker
        $class_name::start($worker);
    }

    //进行通信进程链接
    $con = new AsyncTcpConnection('ws://127.0.1.1:2120');
    $con->onConnect = function ($con) {
        // $con->send('helloDuangsignal');
    };
    //注册消息回调
    $callback = 'app\web\controller\Develop';
    $classfun = 'send';
    $_signalid = Randomste(); //获取随机字符串作为通信id
    $SignalClient = new SignalClient($con, $callback, $classfun);
    $con->onMessage = [$SignalClient, 'onMessage'];
    $con->connect();
    $register = ['signalid' => $_signalid, 'tosignalid' => $_signalid, 'uid' => 'web', 'touid' => '', 'type' => '9', 'sendtype' => '9', 'status' => '', 'sendtime' => time(), 'readtime' => ''];
    SignalSend($register); //实例化完成后直接发一条信息把进程id注册到通讯进程
    //对App类进行实例化并开始操作
    $app = new App($worker, Container::instance(), Log::channel('default'), app_path(), public_path(), $_signalid);
    Route::load(config_path() . '/route.php');
    // 加载中间件配置，对访问和请求做控制
    Middleware::load(config('middleware', []));
    //加载静态中间件的配置对静态资源访问做控制
    Middleware::load(['__static__' => config('static.middleware', [])]);
    Http::requestClass(Request::class);
    // $aa = get_declared_classes();//列出所有已经正常加载的类库
    $worker->onMessage = [$app, 'onMessage']; //$app是实例化后的类通过类回调方法将实例化的类和参数传入进行onmessage回调
};
Worker::runAll();
