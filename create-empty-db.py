#!/usr/bin/env python3

import psycopg2

# connection establishment
conn = psycopg2.connect(
   database="postgres",
    user='dragon',
    password='password',
    host='localhost',
    port= '5432'
)

conn.autocommit = True

# Creating a cursor object
cursor = conn.cursor()

# query to create a database 
sql = ''' CREATE database seniorDesign ''';

# executing above query
cursor.execute(sql)
print("Database has been created successfully !!");

#create table with systemID and dateTime
cursor.execute("CREATE TABLE alertHistory (systemID integer, dateTime timestamp);")

#create table with employeeID and email
cursor.execute("CREATE TABLE alertEmails (employeeID varchar(80), email varchar(255));")

# Closing the connection
conn.close()