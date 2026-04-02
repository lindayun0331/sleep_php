import time
from threading import Timer
import threading
import requests
from flask import Flask
from flask_cors import CORS
app = Flask(__name__)
CORS(app, resources=r'/*')
phpApi = 'http://localhost:8787/web/develop/dataApi/Admin/get_sleepdata'
def checkHuman():   
    while True:
            # 一秒触发一次方法
            time.sleep(5)
            # print("检查基础功能")
            basic()   
def basic():
    try:
        requests.post(phpApi)
    except requests.exceptions.RequestException as e:
        print(f'发送失败: {e}') 
                         
if __name__ == '__main__':   
     # 启动后台任务线程
    task_thread = threading.Thread(target=checkHuman)
    task_thread.start()
    app.run(debug=False, host='0.0.0.0', port=5004)  
    
