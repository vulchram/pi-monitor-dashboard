#!/usr/bin/env python3

import psycopg2
import configparser

config = configparser.ConfigParser()
config.read('conf.ini')

# connection establishment
conn = psycopg2.connect(
    database= config.get('database-access', 'dbname'),
    user= config.get('database-access', 'user'),
    password= config.get('database-access', 'password'),
    host= config.get('hosting', 'pg_host'),
    port= config.get('hosting', 'pg_port')
)

conn.autocommit = True

# Creating a cursor object
cursor = conn.cursor()

#add end time row to alerthistory
cursor.execute("ALTER TABLE alertHistory ADD COLUMN endTime timestamp;")

# Closing the connection
conn.close()