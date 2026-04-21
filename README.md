# pi-monitor-dashboard
this package contains all the materials required to set up the local dashboard and email notifications

## runtime dependencies:
    - php
    - postgreSQL
    - python
        - psycopg2
        - configparser
    - psycopg2 (python library)
    - php-pgsql

## setup steps: 
1. navigate to `conf.ini`, and configure the system
    - `[database-access]`
        - `dbname`: name of the database to be created/used in the system
        - `user`: name of postgreSQL user with superuser access
        - `password`: password for given user
    - `[email]`
        - `user`: email to use for sending alerts
        - `password`: password/app password for given email
        - remaining fields: email hosting information, dependent on provider (default for gmail)
    - `[hosting]`: hosting information for the postgreSQL database
2. run the `create-empty.db.py` python script to set up the database and tables
3. start the postgreSQL and php servers
    - you may start these manually
    - the `start-servers.sh` script is also provided to start the servers for you, but it will need to be configured
4. the database and interface system are now running
    - navigate to the location your php server is being hosted to view and interact with it
    - an easy way to do this (using the default hosting) is to open a web browser and navigate to `http://localhost:8000/dash`

