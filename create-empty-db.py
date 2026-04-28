#!/usr/bin/env python3

import psycopg2
import configparser

config = configparser.ConfigParser()
config.read('conf.ini')

# connection establishment
conn = psycopg2.connect(
    database= 'postgres',
    user= config.get('database-access', 'user'),
    password= config.get('database-access', 'password'),
    host= config.get('hosting', 'pg_host'),
    port= config.get('hosting', 'pg_port')
)

conn.autocommit = True

# Creating a cursor object
cursor = conn.cursor()

# query to create a database 
dbname = config.get('database-access', 'dbname')
sql = f"CREATE database {dbname}";

# executing above query
cursor.execute(sql)
print("Database has been created successfully !!");

#create table with systemID and dateTime
cursor.execute("CREATE TABLE alertHistory (systemID integer, dateTime timestamp, endTime timestamp);")

#create table with employeeID and email
cursor.execute("CREATE TABLE alertEmails (employeeID varchar(80), email varchar(255));")

# Closing the connection
conn.close()