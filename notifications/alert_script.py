from email_customization.sendalert import Alert
from datetime import datetime
from datetime import timedelta
import psycopg2
import configparser

config = configparser.ConfigParser()
config.read('../conf.ini')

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

#this script is responsible for updating the database and sending out email/sms alerts

#track alert state across function calls
#i had to learn how to use python decorators for this
def alert_state():
    def decorator(func):
        currentAlert = Alert(datetime.now())
        def wrapper(*args, **kwargs):
            nonlocal currentAlert
            result = func(currentAlert, *args, **kwargs)
            currentAlert = result
            return result
        return wrapper
    return decorator
#WORKS IF FUNCTION CALLS ARE IN THE SAME PLACE (ie. script is not reimported)
#i have no clue how calls to this function are implemented, so we shall seeeeee

## CHANGED TO WRAPPER SCRIPT
    #if alert has not been sent for a specified amount of time, send alert like normal
    #if it has been sent within the specified time period, add it to an email to send out at the end of the time period
@alert_state()
def alert(currentAlert, systemID, waveform = ""): #waveform = image file
    
    #new timeout field in config file for alerts
    timeout = int(config.get('alerts', 'timeout'))
    #new merge field for alerts
    merge = int(config.get('alerts', 'merge_limit'))

    #print(currentAlert.body)

    #get dateTime at time alert is called
    dateTime = datetime.now()
    dateTime = dateTime.replace(microsecond = 0)
    #print(dateTime)
    currentAlert.continue_alert(systemID, dateTime, waveform)
    #if period of time since the current alert was created is greater than the timeout, send it and create a new alert object
    ## CHECK to make sure time math is valid
    if (currentAlert.creationTime < dateTime - timedelta(minutes= timeout)):
        currentAlert = send_and_refresh(currentAlert, dateTime)
        print("sent")

    #update db
    #add systemID and datetime to alert database

    #if method called consecutively, compress into a single alert in the database (add ending time)
        #check db, if ending time of the most recent alert with a matching system ID is recent enough, change ending time to current time
            #if not, create new alert entry with starting & ending time equivalent to the current time

    #fetch update time of the most recent alert from the same system
    cursor.execute("SELECT * FROM alertHistory WHERE systemid = %s ORDER BY dateTime DESC;", [systemID])
    row = cursor.fetchone()
    #make sure the fetched row exists
    if (row is not None):
        _, _, latestAlertTime = row
    else:
        latestAlertTime = None
    #make sure latestAlertTime is not empty
    if(latestAlertTime is not None and (latestAlertTime > dateTime - timedelta(minutes= merge))):
        #change "end" column value for fetched alert to the current dateTime
        cursor.execute("UPDATE alertHistory SET endTime = %s WHERE systemid = %s AND endTime = %s;", (dateTime, systemID, latestAlertTime))
    else:
        #add new row (alert) to table with timestamp and end both set to the current dateTime
        cursor.execute("INSERT INTO alertHistory VALUES (%s, %s, %s);", (systemID, dateTime, dateTime))
    #website updates handled through db/php
    return currentAlert

#store time created in the new object (equivalent to when the last alert was sent)
def send_and_refresh(alertObj, currentTime):
    #fetch email list
    cursor.execute("SELECT email FROM alertEmails;")
    temp = list(cursor.fetchall())
    emails = list([item for sublist in temp for item in sublist])
    #send email with information added prior
    alertObj.send_alert(emails)
    #return a new alert object to use next
    return Alert(currentTime)

#new function with timer for emails
#if timeout has passed and there is info in the email object (even if the alert function has not been called), send email with current info and create new blank email
#set up cron job
@alert_state()
def check_for_alerts():
    dateTime = datetime.now()
    if (currentAlert.body != "" and currentAlert.creationTime < dateTime - timedelta(minutes= timeout)):
        currentAlert = send_and_refresh(currentAlert, dateTime)
        print("sent")
        return currentAlert