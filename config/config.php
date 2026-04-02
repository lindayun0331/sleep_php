<?php

/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    Lulu<moralbodhi@gmail.com>
 * @copyright N+ LAB<TIMESCENTER>
 * @link      http://cloud.timescenter.ncn/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */
return [
  'app' => [
    'debug' => env('APP_DEBUG', false),
    'default_timezone' => 'Asia/Shanghai',
  ],
  'autoload' => [
    'files' => [
      base_path() . '/app/functions.php',
      base_path() . '/app/pdo_drive.php' //全局数据库方法库
    ]
  ],
  'bootstrap' => [
    Duang\bootstrap\Container::class,
    Duang\bootstrap\Session::class,
    Duang\bootstrap\db\DuangPdo::class, //实例化数据库
    Duang\bootstrap\Redis::class,
    Duang\bootstrap\Log::class,
    Duang\bootstrap\Translation::class,
    Duang\bootstrap\db\Heartbeat::class, //设置数据库心跳
  ],
  'database' => [

    'default' => 'mysql',

    'connections' => [

      'mysql' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'usleep'),
        'username' => env('DB_USERNAME', 'usleep'),
        'password' => env('DB_PASSWORD', '5wH6Z8Py5mfXMKAB'),
        'unix_socket' => env('DB_SOCKET', '/tmp/mysql.sock'),
        'charset' => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix' => 'duang_',
        'strict' => true,
        'engine' => null,
      ],

      'sqlite' => [
        'driver' => 'sqlite',
        'database' => env('DB_DATABASE', ''),
        'prefix' => '',
      ],

      'pgsql' => [
        'driver' => 'pgsql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE', 'forge'),
        'username' => env('DB_USERNAME', 'forge'),
        'password' => env('DB_PASSWORD', ''),
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
        'sslmode' => 'prefer',
      ],

      'sqlsrv' => [
        'driver' => 'sqlsrv',
        'host' => env('DB_HOST', 'localhost'),
        'port' => env('DB_PORT', '1433'),
        'database' => env('DB_DATABASE', 'forge'),
        'username' => env('DB_USERNAME', 'forge'),
        'password' => env('DB_PASSWORD', ''),
        'charset' => 'utf8',
        'prefix' => '',
      ],
    ],
  ],
  'dependence' => [],
  'exception' => [
    '' => Duang\exception\Handler::class,
  ],
  'log' => [
    'default' => [
      'handlers' => [
        [
          'class' => Monolog\Handler\RotatingFileHandler::class,
          'constructor' => [
            runtime_path() . '/logs/Duang.log',
            Monolog\Logger::DEBUG,
          ],
          'formatter' => [
            'class' => Monolog\Formatter\LineFormatter::class,
            'constructor' => [null, 'Y-m-d H:i:s', true],
          ],
        ]
      ],
    ],
  ],
  'middleware' => [
    'web' => [
        app\web\middleware\AuthCheckTest::class,
        app\web\middleware\AccessControlTest::class,
        app\web\middleware\StaticFile::class,
    ],
    'duang' => [
      // app\duang\middleware\AuthCheckTest::class,
      app\duang\middleware\AccessControlTest::class,
      // app\duang\middleware\StaticFile::class,
    ],
    'dingtalk' => [
      app\dingtalk\middleware\AuthCheckTest::class,
      app\dingtalk\middleware\AccessControlTest::class,
      // app\duang\middleware\StaticFile::class,
    ]
  ],
  'process' => [
    // 文件更新检测
    'monitor' => [
      'handler'     => process\FileMonitor::class,
      'reloadable'  => false,
      'constructor' => [
        // 监控这些目录
        'monitor_dir' => [
          app_path(),
          config_path(),
          base_path() . '/process',
          base_path() . '/duang',
          base_path() . '/app',
          base_path() . '/.env',
          base_path() . '/Develop',
        ],
        // 监控这些后缀的文件
        'monitor_extensions' => [
          'php', 'html', 'htm', 'env', 'hum', 'js'
        ]
      ]
    ],
    // 其它进程
    // 'GlobalDb'  => [
    //     'handler'  => process\GlobalDb::class,
    //     'listen' => 'tcp://0.0.0.0:3030',
    //     'count'  => 1,
    // ],
    // 'Duangsocket'  => [
    //     'handler'  => process\Websocket::class,
    //     'listen' => 'websocket://0.0.0.0:2000',
    //     'count'  => 1,
    // ],
    // 'Iot'  => [
    //   'handler'  => process\Iot::class,
    //   'listen' => 'websocket://0.0.0.0:3000',
    //   'count'  => 1,
    // ],
    // 'Duangsignal'  => [
    //   'handler'  => process\Signal::class,
    //   'listen' => 'websocket://0.0.0.0:2120',
    //   'count'  => 1,
    // ],
  ],
  'redis' => [
    'default' => [
      'host' => env('REDIS_HOST', '127.0.0.1'),
      'password' => env('REDIS_PASSWORD', null),
      'port' => env('REDIS_PORT', 6379),
      'database' => 0,
    ],
  ],
  'server' => [
    'listen'               => 'http://0.0.0.0:8787',
    'transport'            => 'tcp',
    'context'              => [],
    'name'                 => 'Duang',
    'count'                => env('SERVER_PROCESS_COUNT', cpu_count() * 2),
    // 'count'                => env('SERVER_PROCESS_COUNT', 1), //做测试整一个进程
    'user'                 => env('SERVER_PROCESS_USER', ''),
    'group'                => env('SERVER_PROCESS_GROUP', ''),
    'pid_file'             => runtime_path() . '/Duang.pid',
    'max_request'          => 1000000,
    'stdout_file'          => runtime_path() . '/logs/stdout.log',
    'max_package_size'     => 10 * 1024 * 1024
  ],
  'session' => [
    'type'    => 'file', // or redis or redis_cluster
    'handler' => Duang\FileSessionHandler::class,
    'config' => [
      'file' => [
        'save_path' => runtime_path() . '/sessions',
      ],
      'redis' => [
        'host'      => '127.0.0.1',
        'port'      => 6379,
        'auth'      => '',
        'timeout'   => 2,
        'database'  => '',
        'prefix'    => 'redis_session_',
      ],
      'redis_cluster' => [
        'host'    => ['127.0.0.1:7000', '127.0.0.1:7001', '127.0.0.1:7001'],
        'timeout' => 2,
        'auth'    => '',
        'prefix'  => 'redis_session_',
      ]
    ],
    'session_name' => 'PHPSID',
  ],
  'static' => [
    'enable'     => true, // 是否支持静态文件
    'middleware' => [     // 静态文件中间件
      app\web\middleware\StaticFile::class,
      app\duang\middleware\StaticFile::class
    ],
  ],
  'translation' => [
    // 默认语言
    'locale' => 'zh_CN',
    // 回退语言
    'fallback_locale' => ['zh_CN', 'en'],
    // 语言文件存放的文件夹
    'path' => base_path() . '/resource/translations',
  ],
  'view' => [
    'view_suffix' => 'hum',
    'options' => [
      // 'cache' => '/path/to/compilation_cache',
      'auto_reload' => true,  //根据文件更新时间，自动更新缓存
      'debug' => true
    ]
  ]
];
