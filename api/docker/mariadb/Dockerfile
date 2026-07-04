FROM mariadb:10.10.2 AS app_mariadb

RUN apt-get update && apt-get install -y \
    nano git curl \
    python3 python3-pip python3-yaml \
    && pip3 install pyyaml

COPY etc/mysql/conf.d /etc/mysql/conf.d/

COPY /etc/mysql/mariadb.conf.d /tmp/mariadb.conf.d/
COPY bin/setup.py /bin/setup.py
RUN python3 /bin/setup.py

#RUN chown -R mysql /etc/mysql/conf.d
#RUN chmod 0644 /etc/mysql/conf.d/*.cnf


