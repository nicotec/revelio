#!/usr/bin/python3
# -*- coding: utf-8 -*-

import os
import subprocess

ip = os.popen("curl ifconfig.me").read().rstrip()
file_dbconfd = '/tmp/mariadb.conf.d/{}.cnf'.format(ip)
file_final = '/etc/mysql/mariadb.conf.d/confdb.cnf'

def system(command):
    CSI="\x1B["
    print(CSI+"31;40m" + command + CSI + "0m")
    return os.system(command)

print('-------------------' + ip + '-------------------------')

if os.path.exists(file_dbconfd):
    system("cp {} {}".format(file_dbconfd,file_final))
    system("chmod 0444 {}".format(file_final))
