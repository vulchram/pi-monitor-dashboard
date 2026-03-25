from email_customization.sendalert import send_alert
from datetime import datetime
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
#may also update website depending on implementation
def alert(systemID, waveform = ""): #waveform = image file
    #get dateTime at time alert is called
    dateTime = datetime.today()
    dateTime = dateTime.replace(microsecond = 0);
    print(dateTime)
    #send emails/sms
    cursor.execute("SELECT email FROM alertEmails;")
    temp = list(cursor.fetchall())
    emails = list([item for sublist in temp for item in sublist])
    print(emails)
    send_alert(systemID, dateTime, waveform, emails)

    #update db
    #add systemID and datetime to alert database
    cursor.execute("INSERT INTO alertHistory VALUES (%s, %s);", (systemID, dateTime))

    #change waveform image on website and switch indicator to "issue" status