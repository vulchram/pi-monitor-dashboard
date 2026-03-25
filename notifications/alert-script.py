from email_customization/sendalert import send_alert
from datetime import datetime
#import db connection library

#this script is responsible for updating the database and sending out email/sms alerts
#may also update website depending on implementation
def alert(systemID, waveform = ""): #waveform = image file
    #get dateTime at time alert is called
    #dateTime = datetime.

    #send emails/sms
    send_alert(systemID, dateTime, waveform)

    #update db
    #add systemID and datetime to alert database

    #change waveform image on website and switch indicator to "issue" status